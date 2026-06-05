<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect('admin/products.php');
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Fetch current image
$stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? LIMIT 1");
$stmt->execute([$product_id]);
$current_image = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) die("CSRF Failed");

    $name = sanitize($_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $sku = sanitize($_POST['sku']);
    $featured = isset($_POST['featured']) ? 1 : 0;

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, category_id = ?, description = ?, price = ?, sku = ?, featured = ? WHERE id = ?");
        $stmt->execute([$name, $category_id, $description, $price, $sku, $featured, $product_id]);

        // Handle Image Replacement
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
            $uploadDir = '../uploads/products/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileTmpPath = $_FILES['product_image']['tmp_name'];
            $fileName = $_FILES['product_image']['name'];
            $fileSize = $_FILES['product_image']['size'];
            $fileType = mime_content_type($fileTmpPath);
            $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (in_array($extension, $allowedExtensions) && in_array($fileType, $allowedMimeTypes)) {
                if ($fileSize <= 5 * 1024 * 1024) {
                    $newFileName = uniqid('product_', true) . '.' . $extension;
                    $destPath = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        // Delete old image file
                        if ($current_image) {
                            $oldFile = '../' . $current_image['image_url'];
                            if (file_exists($oldFile)) {
                                unlink($oldFile);
                            }
                            // Update DB
                            $imageUrl = 'uploads/products/' . $newFileName;
                            $stmt = $pdo->prepare("UPDATE product_images SET image_url = ? WHERE id = ?");
                            $stmt->execute([$imageUrl, $current_image['id']]);
                        } else {
                            // Insert new if none existed
                            $imageUrl = 'uploads/products/' . $newFileName;
                            $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                            $stmt->execute([$product_id, $imageUrl]);
                        }
                    }
                } else {
                    throw new Exception("File size exceeds 5MB.");
                }
            } else {
                throw new Exception("Invalid file type.");
            }
        }

        $pdo->commit();
        setFlash('success', 'Product updated successfully!');
        redirect('admin/products.php');
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - NexaMart Admin</title>
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-card { max-width: 800px; margin: 40px auto; padding: 40px; border-radius: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 12px; border-radius: 10px; border: 1px solid var(--glass-border); background: var(--glass-bg); color: var(--text-main);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card glass">
            <h1>Edit Product</h1>
            <?php if (isset($error)): ?>
                <p style="color: var(--danger); margin-bottom: 15px;"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data" style="margin-top:30px;">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>SKU</label>
                    <input type="text" name="sku" value="<?php echo $product['sku']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5" required><?php echo $product['description']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Current Image</label>
                    <?php if ($current_image): ?>
                        <img src="../<?php echo $current_image['image_url']; ?>" style="width:100px; display:block; margin-bottom:10px; border-radius:10px;">
                    <?php else: ?>
                        <p class="text-muted">No image uploaded.</p>
                    <?php endif; ?>
                    <label>Change Image</label>
                    <input type="file" name="product_image" accept="image/*">
                </div>
                <div class="form-group">
                    <label><input type="checkbox" name="featured" <?php echo $product['featured'] ? 'checked' : ''; ?>> Featured Product</label>
                </div>
                <div style="display:flex; gap:15px; margin-top:30px;">
                    <button type="submit" class="btn-primary" style="border:none; cursor:pointer;">Update Product</button>
                    <a href="products.php" class="glass" style="padding:15px 30px; border-radius:10px; text-decoration:none; color:var(--text-main);">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

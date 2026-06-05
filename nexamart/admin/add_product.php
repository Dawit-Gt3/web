<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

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
        $stmt = $pdo->prepare("INSERT INTO products (name, category_id, description, price, sku, featured) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $category_id, $description, $price, $sku, $featured]);
        $product_id = $pdo->lastInsertId();

        // Handle Image Upload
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
                if ($fileSize <= 5 * 1024 * 1024) { // 5MB
                    $newFileName = uniqid('product_', true) . '.' . $extension;
                    $destPath = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        $imageUrl = 'uploads/products/' . $newFileName;
                        $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                        $stmt->execute([$product_id, $imageUrl]);
                    }
                } else {
                    throw new Exception("File size exceeds 5MB.");
                }
            } else {
                throw new Exception("Invalid file type.");
            }
        }

        $pdo->commit();
        setFlash('success', 'Product added successfully!');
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
    <title>Add Product - NexaMart Admin</title>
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
            <h1>Add New Product</h1>
            <?php if (isset($error)): ?>
                <p style="color: var(--danger); margin-bottom: 15px;"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data" style="margin-top:30px;">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" required>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" step="0.01" name="price" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>SKU</label>
                    <input type="text" name="sku" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="product_image" accept="image/*">
                </div>
                <div class="form-group">
                    <label><input type="checkbox" name="featured"> Featured Product</label>
                </div>
                <div style="display:flex; gap:15px; margin-top:30px;">
                    <button type="submit" class="btn-primary" style="border:none; cursor:pointer;">Save Product</button>
                    <a href="products.php" class="glass" style="padding:15px 30px; border-radius:10px; text-decoration:none; color:var(--text-main);">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

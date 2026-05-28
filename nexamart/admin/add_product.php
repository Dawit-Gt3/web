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

    $stmt = $pdo->prepare("INSERT INTO products (name, category_id, description, price, sku, featured) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $category_id, $description, $price, $sku, $featured])) {
        setFlash('success', 'Product added successfully!');
        redirect('admin/products.php');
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
            <form method="POST" style="margin-top:30px;">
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

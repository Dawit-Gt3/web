<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) die("CSRF Failed");
    $id = (int)$_POST['product_id'];

    // Fetch images to delete from disk
    $stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ?");
    $stmt->execute([$id]);
    $images = $stmt->fetchAll();

    foreach ($images as $img) {
        $filePath = '../' . $img['image_url'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Deleting product will cascade delete images in DB (if foreign key is set correctly)
    // Or we manually delete them if unsure about cascade
    $pdo->prepare("DELETE FROM product_images WHERE product_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);

    setFlash('success', 'Product and its images deleted');
    redirect('admin/products.php');
}

$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - NexaMart</title>
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar { padding: 30px; border-radius: 0 20px 20px 0; }
        .sidebar-menu { margin-top: 50px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 15px; padding: 15px; color: var(--text-main); text-decoration: none; border-radius: 10px; margin-bottom: 10px; }
        .sidebar-menu a.active { background: var(--primary); color: white; }
        .main-content { padding: 40px; }
        .table-card { padding: 30px; border-radius: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid var(--glass-border); }
        .btn-add { background: var(--primary); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar glass">
            <a href="../index.php" class="logo">Nexa<span>Mart</span></a>
            <div class="sidebar-menu">
                <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
                <a href="products.php" class="active"><i class="fas fa-box"></i> Products</a>
                <a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a>
                <a href="users.php"><i class="fas fa-users"></i> Customers</a>
            </div>
        </aside>

        <main class="main-content">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
                <h1>Manage Products</h1>
                <a href="add_product.php" class="btn-add"><i class="fas fa-plus"></i> Add Product</a>
            </div>

            <div class="table-card glass">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <?php
                                    $img_stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ? LIMIT 1");
                                    $img_stmt->execute([$p['id']]);
                                    $p_img = $img_stmt->fetchColumn();
                                    $display_img = getImageUrl($p_img, '../');
                                ?>
                                <td><img src="<?php echo $display_img; ?>" style="width:50px; border-radius:5px;"></td>
                                <td><?php echo $p['name']; ?></td>
                                <td><?php echo $p['category_name']; ?></td>
                                <td><?php echo formatPrice($p['price']); ?></td>
                                <td><span class="badge" style="background:var(--success); padding:5px 10px;"><?php echo $p['sku']; ?></span></td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $p['id']; ?>" style="color:var(--info); margin-right:15px;"><i class="fas fa-edit"></i></a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                        <button type="submit" name="delete_product" style="background:none; border:none; color:var(--danger); cursor:pointer;"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>

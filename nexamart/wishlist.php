<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Handle remove
if (isset($_GET['remove'])) {
    $pid = (int)$_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $pid]);
    setFlash('success', 'Removed from wishlist');
    redirect('wishlist.php');
}

$stmt = $pdo->prepare("
    SELECT p.* FROM products p
    JOIN wishlist w ON p.id = w.product_id
    WHERE w.user_id = ?
");
$stmt->execute([$user_id]);
$wishlist = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1>My Wishlist</h1>

        <?php if (empty($wishlist)): ?>
            <div class="glass" style="padding: 50px; text-align: center; border-radius: 20px; margin-top: 30px;">
                <i class="far fa-heart" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 20px;"></i>
                <h2>Your wishlist is empty</h2>
                <a href="search.php" class="btn-primary" style="display:inline-block; margin-top:20px; text-decoration:none;">Explore Products</a>
            </div>
        <?php else: ?>
            <div class="product-grid" style="margin-top: 30px; display:grid; grid-template-columns: repeat(4, 1fr); gap: 25px;">
                <?php foreach ($wishlist as $p):
                    $img_stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ? LIMIT 1");
                    $img_stmt->execute([$p['id']]);
                    $p_img = $img_stmt->fetchColumn() ?: 'assets/images/no-image.png';
                ?>
                    <div class="product-card glass" data-aos="fade-up">
                        <img src="<?php echo $p_img; ?>" style="width:100%; border-radius:15px; margin-bottom:15px;">
                        <h4><?php echo $p['name']; ?></h4>
                        <p class="text-primary"><?php echo formatPrice($p['price']); ?></p>
                        <div style="display:flex; gap:10px; margin-top:15px;">
                            <a href="product.php?id=<?php echo $p['id']; ?>" class="btn-primary" style="flex:1; text-align:center; padding:10px; font-size:0.8rem; text-decoration:none;">Buy Now</a>
                            <a href="?remove=<?php echo $p['id']; ?>" style="padding:10px; border-radius:10px; background:rgba(239, 68, 68, 0.1); color:var(--danger); border:none;"><i class="fas fa-trash"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/vendor/aos.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

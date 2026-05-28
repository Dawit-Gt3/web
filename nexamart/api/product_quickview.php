<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) exit('Product not found');
?>
<div style="display:grid; grid-template-columns: 1fr 1fr; gap:30px;">
    <img src="images/products/<?php echo $p['sku']; ?>_1.jpg" style="width:100%; border-radius:15px;">
    <div>
        <h2><?php echo $p['name']; ?></h2>
        <h3 style="color:var(--primary); margin:15px 0;"><?php echo formatPrice($p['price']); ?></h3>
        <p class="text-muted"><?php echo substr($p['description'], 0, 200); ?>...</p>
        <a href="product.php?id=<?php echo $p['id']; ?>" class="btn-primary" style="display:inline-block; margin-top:20px; text-decoration:none;">Full Details</a>
    </div>
</div>

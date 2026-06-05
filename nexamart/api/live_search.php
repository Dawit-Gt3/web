<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$q = sanitize($_GET['q'] ?? '');
if (strlen($q) < 2) exit();

$stmt = $pdo->prepare("SELECT id, name, sku, price FROM products WHERE name LIKE ? AND status = 'active' LIMIT 5");
$stmt->execute(["%$q%"]);
$results = $stmt->fetchAll();

foreach ($results as $r) {
    $img_stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ? LIMIT 1");
    $img_stmt->execute([$r['id']]);
    $p_img = getImageUrl($img_stmt->fetchColumn());
    // Fix relative path if needed, but since it's called from index.php usually it's fine.
    // However, if called directly from api/ it might need ../
    echo "
    <a href='product.php?id={$r['id']}' class='search-item'>
        <img src='{$p_img}' width='40'>
        <div>
            <p>{$r['name']}</p>
            <small>".formatPrice($r['price'])."</small>
        </div>
    </a>";
}
?>
<style>
.search-item { display: flex; align-items: center; gap: 10px; padding: 10px; text-decoration: none; color: var(--text-main); border-bottom: 1px solid var(--glass-border); }
.search-item:hover { background: var(--glass-bg); }
.search-item img { border-radius: 5px; }
</style>

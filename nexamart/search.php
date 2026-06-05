<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$query = sanitize($_GET['q'] ?? '');
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = sanitize($_GET['sort'] ?? 'newest');

$sql = "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.status = 'active'";
$params = [];

if ($query) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$query%";
    $params[] = "%$query%";
}

if ($category_id) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_id;
}

switch ($sort) {
    case 'price_low': $sql .= " ORDER BY p.price ASC"; break;
    case 'price_high': $sql .= " ORDER BY p.price DESC"; break;
    case 'newest': $sql .= " ORDER BY p.created_at DESC"; break;
    default: $sql .= " ORDER BY p.created_at DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .search-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        .filter-sidebar {
            padding: 25px;
            border-radius: 20px;
            height: fit-content;
        }
        .filter-group { margin-bottom: 25px; }
        .filter-group h4 { margin-bottom: 15px; }
        .filter-group a {
            display: block;
            color: var(--text-muted);
            text-decoration: none;
            margin-bottom: 8px;
            transition: 0.3s;
        }
        .filter-group a:hover, .filter-group a.active { color: var(--primary); }
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        @media (max-width: 768px) {
            .search-layout { grid-template-columns: 1fr; }
            .filter-sidebar { display: none; }
            .results-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; }
        }
        .product-card {
            padding: 15px;
            border-radius: 20px;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }
        .product-card:hover { transform: translateY(-5px); }
        .product-card img {
            width: 100%;
            border-radius: 15px;
            margin-bottom: 15px;
        }
        .badge-sale {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--danger);
            color: white;
            padding: 4px 10px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="search-layout">
            <aside class="filter-sidebar glass" data-aos="fade-right">
                <div class="filter-group">
                    <h4>Categories</h4>
                    <a href="search.php" class="<?php echo !$category_id ? 'active' : ''; ?>">All Categories</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="search.php?category=<?php echo $cat['id']; ?>" class="<?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                            <?php echo $cat['name']; ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="filter-group">
                    <h4>Sort By</h4>
                    <a href="search.php?sort=newest" class="<?php echo $sort == 'newest' ? 'active' : ''; ?>">Newest Arrivals</a>
                    <a href="search.php?sort=price_low" class="<?php echo $sort == 'price_low' ? 'active' : ''; ?>">Price: Low to High</a>
                    <a href="search.php?sort=price_high" class="<?php echo $sort == 'price_high' ? 'active' : ''; ?>">Price: High to Low</a>
                </div>
            </aside>

            <main>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <h3>Showing <?php echo count($products); ?> products</h3>
                </div>

                <div class="results-grid">
                    <?php foreach ($products as $p):
                        $img_stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ? LIMIT 1");
                        $img_stmt->execute([$p['id']]);
                        $p_img = getImageUrl($img_stmt->fetchColumn());
                    ?>
                        <div class="product-card glass" data-aos="fade-up">
                            <?php if ($p['discount_price']): ?>
                                <span class="badge-sale">Sale</span>
                            <?php endif; ?>
                            <a href="product.php?id=<?php echo $p['id']; ?>">
                                <img src="<?php echo $p_img; ?>" alt="<?php echo $p['name']; ?>" style="height:180px; object-fit:cover;">
                            </a>
                            <p class="text-muted" style="font-size:0.8rem;"><?php echo $p['category_name']; ?></p>
                            <h4 style="margin:5px 0;"><?php echo $p['name']; ?></h4>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <div>
                                    <?php if ($p['discount_price']): ?>
                                        <strong style="color:var(--primary);"><?php echo formatPrice($p['discount_price']); ?></strong>
                                        <small style="text-decoration:line-through; color:var(--text-muted);"><?php echo formatPrice($p['price']); ?></small>
                                    <?php else: ?>
                                        <strong><?php echo formatPrice($p['price']); ?></strong>
                                    <?php endif; ?>
                                </div>
                                <button class="btn-wishlist" style="background:none; border:none; color:var(--text-muted); cursor:pointer;"><i class="far fa-heart"></i></button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </main>
        </div>
    </div>

    <script src="assets/vendor/aos.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

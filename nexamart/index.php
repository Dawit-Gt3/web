<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Fetch featured products
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.featured = 1 LIMIT 8");
$stmt->execute();
$featured = $stmt->fetchAll();

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexaMart - Modern E-Commerce</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/vendor/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/vendor/aos.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .hero {
            height: 600px;
            display: flex;
            align-items: center;
            border-radius: 30px;
            margin-top: 20px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(236, 72, 153, 0.2)), url('images/hero-bg.jpg');
            background-size: cover;
            position: relative;
            overflow: hidden;
        }
        .hero-content { max-width: 600px; padding-left: 80px; }
        .hero-content h1 { font-size: 4rem; font-weight: 800; margin-bottom: 20px; line-height: 1.1; }
        .hero-content p { font-size: 1.2rem; color: var(--text-muted); margin-bottom: 30px; }
        .btn-primary {
            padding: 15px 40px; background: var(--primary); color: white; border-radius: 12px; text-decoration: none; font-weight: 700; transition: 0.3s;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4); }

        .section-title { text-align: center; margin: 80px 0 40px; }
        .section-title h2 { font-size: 2.5rem; }

        .cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 20px; }
        .cat-card { text-align: center; padding: 20px; border-radius: 20px; transition: 0.3s; text-decoration: none; color: var(--text-main); }
        .cat-card:hover { transform: translateY(-10px); background: var(--primary); color: white; }
        .cat-card i { font-size: 2.5rem; margin-bottom: 15px; display: block; }

        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 30px; }

        @media (max-width: 768px) {
            .hero { height: auto; padding: 50px 20px; border-radius: 20px; }
            .hero-content { padding-left: 0; text-align: center; }
            .hero-content h1 { font-size: 2.5rem; }
            .product-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; }
            .cat-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <section class="hero glass" data-aos="zoom-out">
            <div class="hero-content">
                <span style="color: var(--primary); font-weight: 700; letter-spacing: 2px;">NEW ARRIVAL</span>
                <h1>Next-Gen Shopping Experience</h1>
                <p>Discover the latest in tech, fashion, and lifestyle. Elevate your everyday with NexaMart.</p>
                <a href="search.php" class="btn-primary">Shop Now <i class="fas fa-arrow-right"></i></a>
            </div>
        </section>

        <section class="section-title">
            <h2>Shop by Category</h2>
            <div class="cat-grid" style="margin-top: 40px;">
                <?php
                $icons = ['laptop', 'tshirt', 'mobile-alt', 'gamepad', 'couch', 'clock'];
                foreach ($categories as $idx => $cat):
                ?>
                    <a href="search.php?category=<?php echo $cat['id']; ?>" class="cat-card glass" data-aos="fade-up" data-aos-delay="<?php echo $idx * 100; ?>">
                        <i class="fas fa-<?php echo $icons[$idx % 6]; ?>"></i>
                        <strong><?php echo $cat['name']; ?></strong>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section-title">
            <h2>Featured Products</h2>
            <div class="product-grid" style="margin-top: 40px;">
                <?php foreach ($featured as $p):
                    $img_stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ? LIMIT 1");
                    $img_stmt->execute([$p['id']]);
                    $p_img = getImageUrl($img_stmt->fetchColumn());
                ?>
                    <div class="product-card glass" data-aos="fade-up">
                        <div style="position:relative;">
                            <img src="<?php echo $p_img; ?>" style="width:100%; border-radius:15px; margin-bottom:15px; height:200px; object-fit:cover;">
                            <button class="quick-view" onclick="openQuickView(<?php echo $p['id']; ?>)" style="position:absolute; bottom:20px; left:50%; transform:translateX(-50%); padding:10px 20px; border-radius:20px; border:none; background:rgba(255,255,255,0.8); cursor:pointer; opacity:0; transition:0.3s;">Quick View</button>
                        </div>
                        <h4><?php echo $p['name']; ?></h4>
                        <p class="text-primary" style="font-weight:700;"><?php echo formatPrice($p['price']); ?></p>
                        <a href="product.php?id=<?php echo $p['id']; ?>" class="btn-primary" style="display:block; text-align:center; padding:10px; margin-top:15px; font-size:0.9rem;">View Detail</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <!-- Quick View Modal -->
    <div id="quickview-modal" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div class="modal-content glass" style="max-width:800px; width:90%; padding:30px; border-radius:20px; position:relative;">
            <button onclick="closeModal()" style="position:absolute; top:20px; right:20px; background:none; border:none; font-size:1.5rem; cursor:pointer;">&times;</button>
            <div id="modal-body"></div>
        </div>
    </div>

    <script src="assets/vendor/swiper-bundle.min.js"></script>
    <script src="assets/vendor/aos.js"></script>
    <script src="js/main.js"></script>
    <script>
        function openQuickView(id) {
            const modal = document.getElementById('quickview-modal');
            modal.style.display = 'flex';
            document.getElementById('modal-body').innerHTML = '<p>Loading...</p>';

            fetch(`api/product_quickview.php?id=${id}`)
                .then(res => res.text())
                .then(html => {
                    document.getElementById('modal-body').innerHTML = html;
                });
        }
        function closeModal() {
            document.getElementById('quickview-modal').style.display = 'none';
        }
    </script>
</body>
</html>

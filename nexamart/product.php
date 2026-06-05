<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND p.status = 'active'
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('index.php');
}

// Fetch images
$stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
$stmt->execute([$product_id]);
$images = $stmt->fetchAll();

// Fetch variants
$stmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ?");
$stmt->execute([$product_id]);
$variants = $stmt->fetchAll();

// Fetch reviews
$stmt = $pdo->prepare("
    SELECT r.*, u.name as user_name, u.image as user_image
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ? AND r.status = 'approved'
    ORDER BY r.created_at DESC
");
$stmt->execute([$product_id]);
$reviews = $stmt->fetchAll();

// Recommended products (same category)
$stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category_id'], $product_id]);
$recommendations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/vendor/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 30px;
        }
        @media (max-width: 768px) {
            .product-grid { grid-template-columns: 1fr; gap: 30px; }
            .product-info h1 { font-size: 1.8rem; }
        }
        .product-gallery .main-img {
            width: 100%;
            border-radius: 20px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
        }
        .thumb-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        .thumb-grid img {
            width: 100%;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        .thumb-grid img:hover { transform: scale(1.05); }
        .product-info h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .price-tag { font-size: 2rem; font-weight: 700; color: var(--primary); margin: 20px 0; }
        .price-tag .original { text-decoration: line-through; color: var(--text-muted); font-size: 1.2rem; margin-left: 10px; }
        .variant-selector { margin-bottom: 30px; }
        .variant-selector label { display: block; margin-bottom: 10px; font-weight: 600; }
        .variant-options { display: flex; gap: 10px; flex-wrap: wrap; }
        .variant-btn {
            padding: 8px 20px;
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            background: var(--glass-bg);
            cursor: pointer;
            transition: 0.3s;
        }
        .variant-btn.active { background: var(--primary); color: white; border-color: var(--primary); }
        .qty-input {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }
        .qty-input input {
            width: 60px;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid var(--glass-border);
            text-align: center;
        }
        .btn-add-cart {
            width: 100%;
            padding: 15px;
            border-radius: 10px;
            border: none;
            background: var(--primary);
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .review-section { margin-top: 80px; }
        .review-card { margin-bottom: 20px; padding: 20px; border-radius: 15px; }
        .stars { color: var(--accent); }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="product-grid">
            <div class="product-gallery" data-aos="fade-right">
                <img src="<?php echo !empty($images) ? getImageUrl($images[0]['image_url']) : 'assets/images/no-image.png'; ?>" id="main-product-img" class="main-img" alt="<?php echo $product['name']; ?>">
                <div class="thumb-grid">
                    <?php foreach ($images as $img): ?>
                        <img src="<?php echo getImageUrl($img['image_url']); ?>" onclick="document.getElementById('main-product-img').src=this.src">
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="product-info" data-aos="fade-left">
                <span class="text-muted"><?php echo $product['category_name']; ?></span>
                <h1><?php echo $product['name']; ?></h1>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <span class="text-muted">(<?php echo count($reviews); ?> Reviews)</span>
                </div>

                <div class="price-tag">
                    <?php if ($product['discount_price']): ?>
                        <?php echo formatPrice($product['discount_price']); ?>
                        <span class="original"><?php echo formatPrice($product['price']); ?></span>
                    <?php else: ?>
                        <?php echo formatPrice($product['price']); ?>
                    <?php endif; ?>
                </div>

                <p class="text-muted" style="margin-bottom: 30px;"><?php echo $product['description']; ?></p>

                <?php if ($variants): ?>
                    <div class="variant-selector">
                        <label>Select Variation</label>
                        <div class="variant-options">
                            <?php foreach ($variants as $index => $v): ?>
                                <button class="variant-btn <?php echo $index === 0 ? 'active' : ''; ?>"
                                        data-id="<?php echo $v['id']; ?>"
                                        data-price="<?php echo $v['additional_price']; ?>"
                                        data-stock="<?php echo $v['stock_quantity']; ?>">
                                    <?php echo $v['color'] . ' ' . $v['size']; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="qty-input">
                    <label>Quantity</label>
                    <input type="number" id="qty" value="1" min="1">
                    <span class="text-muted" id="stock-display">In Stock</span>
                </div>

                <button class="btn-add-cart" id="add-to-cart-btn">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </div>
        </div>

        <div class="review-section">
            <h2>Customer Reviews</h2>
            <?php if (empty($reviews)): ?>
                <p>No reviews yet. Be the first to review!</p>
            <?php else: ?>
                <?php foreach ($reviews as $rev): ?>
                    <div class="review-card glass">
                        <div style="display:flex; align-items:center; gap:15px; margin-bottom:10px;">
                            <img src="uploads/<?php echo $rev['user_image']; ?>" style="width:40px; height:40px; border-radius:50%;">
                            <div>
                                <strong><?php echo $rev['user_name']; ?></strong>
                                <div class="stars">
                                    <?php for($i=0; $i<$rev['rating']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                                </div>
                            </div>
                        </div>
                        <p><?php echo $rev['comment']; ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div style="margin-top: 80px;">
            <h2>You May Also Like</h2>
            <div class="recommendations-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:20px; margin-top:20px;">
                <!-- Product Card Placeholder -->
                <?php foreach ($recommendations as $rec):
                    $img_stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ? LIMIT 1");
                    $img_stmt->execute([$rec['id']]);
                    $rec_img = getImageUrl($img_stmt->fetchColumn());
                ?>
                    <div class="product-card glass" style="padding:15px; border-radius:15px;">
                        <img src="<?php echo $rec_img; ?>" style="width:100%; border-radius:10px; margin-bottom:10px; height:150px; object-fit:cover;">
                        <h4><?php echo $rec['name']; ?></h4>
                        <p class="text-primary"><?php echo formatPrice($rec['price']); ?></p>
                        <a href="product.php?id=<?php echo $rec['id']; ?>" class="btn-view" style="display:block; text-align:center; margin-top:10px; color:var(--primary); text-decoration:none;">View Product</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script src="assets/vendor/aos.js"></script>
    <script src="js/main.js"></script>
    <script>
        document.querySelectorAll('.variant-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.variant-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        document.getElementById('add-to-cart-btn').addEventListener('click', function() {
            const variantBtn = document.querySelector('.variant-btn.active');
            const variantId = variantBtn ? variantBtn.dataset.id : null;
            const productId = <?php echo $product_id; ?>;
            const quantity = document.getElementById('qty').value;

            fetch('api/cart_actions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=add&product_id=${productId}&variant_id=${variantId}&quantity=${quantity}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    updateCartCount();
                } else {
                    showToast(data.message, 'error');
                    if(data.redirect) window.location.href = data.redirect;
                }
            });
        });

        function updateCartCount() {
            fetch('api/cart_actions.php?action=count')
            .then(res => res.json())
            .then(data => {
                document.getElementById('cart-count').innerText = data.count;
            });
        }
        updateCartCount();
    </script>
</body>
</html>

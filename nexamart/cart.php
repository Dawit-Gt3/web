<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Fetch cart items
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price, p.discount_price, p.sku, v.color, v.size, v.additional_price
    FROM cart c
    JOIN products p ON c.product_id = p.id
    LEFT JOIN product_variants v ON c.variant_id = v.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$subtotal = 0;
foreach ($cart_items as $item) {
    $price = $item['discount_price'] ?: $item['price'];
    $price += $item['additional_price'];
    $subtotal += $price * $item['quantity'];
}
$tax = $subtotal * 0.05; // 5% Tax
$total = $subtotal + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            margin-top: 30px;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }
        .cart-table th { text-align: left; padding: 15px; border-bottom: 1px solid var(--glass-border); }
        .cart-table td { padding: 20px 15px; border-bottom: 1px solid var(--glass-border); }
        .product-cell { display: flex; align-items: center; gap: 15px; }
        .product-cell img { width: 70px; border-radius: 10px; }
        .qty-controls { display: flex; align-items: center; gap: 10px; }
        .qty-btn { width: 30px; height: 30px; border-radius: 5px; border: 1px solid var(--glass-border); background: var(--glass-bg); cursor: pointer; }
        .summary-card { padding: 30px; border-radius: 20px; height: fit-content; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .btn-checkout {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1>Shopping Cart</h1>

        <?php if (empty($cart_items)): ?>
            <div class="glass" style="padding: 50px; text-align: center; border-radius: 20px; margin-top: 30px;">
                <i class="fas fa-shopping-basket" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 20px;"></i>
                <h2>Your cart is empty</h2>
                <p class="text-muted">Looks like you haven't added anything yet.</p>
                <a href="search.php" class="btn-checkout" style="display:inline-block; width:auto; margin-top:20px; text-decoration:none;">Go Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-list glass" style="border-radius: 20px;">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item):
                                $price = $item['discount_price'] ?: $item['price'];
                                $price += $item['additional_price'];
                                $img_stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ? LIMIT 1");
                                $img_stmt->execute([$item['product_id']]);
                                $p_img = $img_stmt->fetchColumn() ?: 'https://via.placeholder.com/400';
                            ?>
                                <tr>
                                    <td>
                                        <div class="product-cell">
                                            <img src="<?php echo $p_img; ?>">
                                            <div>
                                                <h4><?php echo $item['name']; ?></h4>
                                                <small class="text-muted">
                                                    <?php echo $item['color'] ? "Color: {$item['color']}" : ''; ?>
                                                    <?php echo $item['size'] ? " | Size: {$item['size']}" : ''; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="qty-controls">
                                            <button class="qty-btn" onclick="updateQty(<?php echo $item['id']; ?>, -1)">-</button>
                                            <span><?php echo $item['quantity']; ?></span>
                                            <button class="qty-btn" onclick="updateQty(<?php echo $item['id']; ?>, 1)">+</button>
                                        </div>
                                    </td>
                                    <td><?php echo formatPrice($price * $item['quantity']); ?></td>
                                    <td>
                                        <button onclick="removeItem(<?php echo $item['id']; ?>)" style="background:none; border:none; color:var(--danger); cursor:pointer;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="summary-card glass">
                    <h3>Order Summary</h3>
                    <hr style="margin: 20px 0; border: none; border-top: 1px solid var(--glass-border);">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?php echo formatPrice($subtotal); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (5%)</span>
                        <span><?php echo formatPrice($tax); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span style="color: var(--success);">FREE</span>
                    </div>
                    <hr style="margin: 20px 0; border: none; border-top: 1px solid var(--glass-border);">
                    <div class="summary-row" style="font-size: 1.2rem; font-weight: 700;">
                        <span>Total</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                    <a href="checkout.php" class="btn-checkout" style="display:block; text-align:center; text-decoration:none;">Proceed to Checkout</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="js/main.js"></script>
    <script>
        function updateQty(id, delta) {
            fetch('api/cart_actions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=update&cart_id=${id}&delta=${delta}`
            }).then(() => location.reload());
        }

        function removeItem(id) {
            if(confirm('Remove item from cart?')) {
                fetch('api/cart_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=remove&cart_id=${id}`
                }).then(() => location.reload());
            }
        }
    </script>
</body>
</html>

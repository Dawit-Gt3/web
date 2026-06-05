<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Get cart total
$stmt = $pdo->prepare("
    SELECT c.*, p.price, p.discount_price, v.additional_price
    FROM cart c
    JOIN products p ON c.product_id = p.id
    LEFT JOIN product_variants v ON c.variant_id = v.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    redirect('cart.php');
}

$subtotal = 0;
foreach ($cart_items as $item) {
    $price = $item['discount_price'] ?: $item['price'];
    $price += $item['additional_price'];
    $subtotal += $price * $item['quantity'];
}
$tax = $subtotal * 0.05;
$total = $subtotal + $tax;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $address = sanitize($_POST['address']);
    $payment_method = sanitize($_POST['payment_method']);

    $pdo->beginTransaction();
    try {
        // Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, discount_amount, final_amount, status, payment_method, payment_status, shipping_address) VALUES (?, ?, 0, ?, 'processing', ?, 'paid', ?)");
        $stmt->execute([$user_id, $subtotal, $total, $payment_method, $address]);
        $order_id = $pdo->lastInsertId();

        // Add Items
        foreach ($cart_items as $item) {
            $price = $item['discount_price'] ?: $item['price'];
            $price += $item['additional_price'];

            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, variant_id, quantity, price) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['product_id'], $item['variant_id'], $item['quantity'], $price]);

            // Update Stock (basic)
            if ($item['variant_id']) {
                $stmt = $pdo->prepare("UPDATE product_variants SET stock_quantity = stock_quantity - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['variant_id']]);
            }
        }

        // Add Loyalty Points
        addLoyaltyPoints($user_id, $total, "Points earned from Order #$order_id");

        // Clear Cart
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);

        $pdo->commit();
        setFlash('success', 'Order placed successfully!');
        redirect('order_confirmation.php?id=' . $order_id);
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Order failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .checkout-layout { display: grid; grid-template-columns: 1fr 400px; gap: 30px; margin-top: 30px; }
        .step-card { padding: 30px; border-radius: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
        .form-group input, .form-group textarea {
            width: 100%; padding: 12px; border-radius: 10px; border: 1px solid var(--glass-border); background: var(--glass-bg); color: var(--text-main);
        }
        .payment-methods { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px; }
        .payment-opt {
            padding: 20px; border: 1px solid var(--glass-border); border-radius: 10px; text-align: center; cursor: pointer; transition: 0.3s;
        }
        .payment-opt.active { border-color: var(--primary); background: rgba(99, 102, 241, 0.1); }
        .payment-opt i { font-size: 1.5rem; display: block; margin-bottom: 10px; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1>Checkout</h1>
        <form method="POST" id="checkout-form">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <div class="checkout-layout">
                <div class="steps">
                    <div class="step-card glass" data-aos="fade-up">
                        <h3><i class="fas fa-truck"></i> Shipping Address</h3>
                        <div class="form-group" style="margin-top:20px;">
                            <label>Full Address</label>
                            <textarea name="address" rows="4" required placeholder="123 Main St, Apartment 4B, New York, NY 10001"></textarea>
                        </div>
                    </div>

                    <div class="step-card glass" data-aos="fade-up">
                        <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                        <div class="payment-methods">
                            <div class="payment-opt active" onclick="selectPayment(this, 'card')">
                                <i class="fas fa-credit-card"></i> Card Payment
                            </div>
                            <div class="payment-opt" onclick="selectPayment(this, 'paypal')">
                                <i class="fab fa-paypal"></i> PayPal
                            </div>
                            <div class="payment-opt" onclick="selectPayment(this, 'chapa')">
                                <i class="fas fa-wallet"></i> Chapa
                            </div>
                            <div class="payment-opt" onclick="selectPayment(this, 'cod')">
                                <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                            </div>
                        </div>
                        <input type="hidden" name="payment_method" id="payment-method-input" value="card">
                    </div>
                </div>

                <div class="order-summary-card glass" style="padding:30px; border-radius:20px; height:fit-content;">
                    <h3>Your Order</h3>
                    <div style="margin-top:20px;">
                        <div class="summary-row"><span>Subtotal</span><span><?php echo formatPrice($subtotal); ?></span></div>
                        <div class="summary-row"><span>Tax (5%)</span><span><?php echo formatPrice($tax); ?></span></div>
                        <hr style="margin:15px 0; border-top:1px solid var(--glass-border);">
                        <div class="summary-row" style="font-size:1.2rem; font-weight:700;"><span>Total</span><span><?php echo formatPrice($total); ?></span></div>
                    </div>
                    <button type="submit" class="btn-checkout" style="margin-top:20px; border:none; padding:15px; width:100%; background:var(--primary); color:white; border-radius:10px; font-weight:600; cursor:pointer;">Complete Purchase</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function selectPayment(el, val) {
            document.querySelectorAll('.payment-opt').forEach(opt => opt.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('payment-method-input').value = val;
        }
    </script>
</body>
</html>

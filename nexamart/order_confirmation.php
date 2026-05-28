<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) redirect('index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container" style="text-align:center; padding-top:50px;">
        <div class="glass" style="max-width:600px; margin:0 auto; padding:50px; border-radius:20px;">
            <i class="fas fa-check-circle" style="font-size:5rem; color:var(--success); margin-bottom:20px;"></i>
            <h1>Thank You!</h1>
            <p class="text-muted" style="font-size:1.2rem; margin-bottom:30px;">Your order <strong>#<?php echo $order_id; ?></strong> has been placed successfully.</p>
            <div style="display:flex; gap:15px; justify-content:center;">
                <a href="orders.php" class="btn-checkout" style="display:inline-block; width:auto; text-decoration:none;">View My Orders</a>
                <a href="api/generate_invoice.php?id=<?php echo $order_id; ?>" class="glass" style="display:inline-block; padding:15px 30px; border-radius:10px; text-decoration:none; color:var(--text-main); font-weight:600;">
                    <i class="fas fa-file-pdf"></i> Download Invoice
                </a>
            </div>
        </div>
    </div>
</body>
</html>

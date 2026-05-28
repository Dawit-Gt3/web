<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .order-card { padding: 25px; border-radius: 20px; margin-bottom: 20px; transition: 0.3s; }
        .order-card:hover { transform: translateY(-5px); }
        .order-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .status-badge { padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; }
        .status-processing { background: var(--info); color: white; }
        .status-delivered { background: var(--success); color: white; }
        .status-pending { background: var(--accent); color: white; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1>My Order History</h1>

        <?php if (empty($orders)): ?>
            <div class="glass" style="padding: 50px; text-align: center; border-radius: 20px; margin-top: 30px;">
                <h2>No orders found</h2>
                <a href="search.php" class="btn-primary" style="display:inline-block; margin-top:20px; text-decoration:none;">Start Shopping</a>
            </div>
        <?php else: ?>
            <div style="margin-top: 30px;">
                <?php foreach ($orders as $o): ?>
                    <div class="order-card glass" data-aos="fade-up">
                        <div class="order-header">
                            <div>
                                <h3 style="margin-bottom:5px;">Order #<?php echo $o['id']; ?></h3>
                                <p class="text-muted"><?php echo date('F d, Y', strtotime($o['created_at'])); ?></p>
                            </div>
                            <span class="status-badge status-<?php echo $o['status']; ?>"><?php echo $o['status']; ?></span>
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                            <div>
                                <p><strong>Total:</strong> <?php echo formatPrice($o['final_amount']); ?></p>
                                <p><strong>Payment:</strong> <?php echo ucfirst($o['payment_method']); ?> (<?php echo ucfirst($o['payment_status']); ?>)</p>
                            </div>
                            <a href="api/generate_invoice.php?id=<?php echo $o['id']; ?>" class="btn-view" style="color:var(--primary); text-decoration:none; font-weight:600;"><i class="fas fa-file-pdf"></i> Invoice</a>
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

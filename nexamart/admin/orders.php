<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$stmt = $pdo->query("
    SELECT o.*, u.name as user_name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) die("CSRF Failed");
    $id = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    setFlash('success', 'Order status updated');
    redirect('admin/orders.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - NexaMart Admin</title>
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar { padding: 30px; border-radius: 0 20px 20px 0; }
        .main-content { padding: 40px; }
        .table-card { padding: 30px; border-radius: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid var(--glass-border); }
        .status-select { padding: 5px; border-radius: 5px; border: 1px solid var(--glass-border); background: var(--glass-bg); color: var(--text-main); }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar glass">
            <a href="../index.php" class="logo">Nexa<span>Mart</span></a>
            <div class="sidebar-menu" style="margin-top:50px;">
                <a href="dashboard.php" style="display:flex; align-items:center; gap:15px; padding:15px; color:var(--text-main); text-decoration:none;"><i class="fas fa-th-large"></i> Dashboard</a>
                <a href="products.php" style="display:flex; align-items:center; gap:15px; padding:15px; color:var(--text-main); text-decoration:none;"><i class="fas fa-box"></i> Products</a>
                <a href="orders.php" style="display:flex; align-items:center; gap:15px; padding:15px; background:var(--primary); color:white; text-decoration:none; border-radius:10px;"><i class="fas fa-shopping-bag"></i> Orders</a>
            </div>
        </aside>
        <main class="main-content">
            <h1>Manage Orders</h1>
            <div class="table-card glass" style="margin-top:30px;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td>#<?php echo $o['id']; ?></td>
                                <td><?php echo $o['user_name']; ?></td>
                                <td><?php echo formatPrice($o['final_amount']); ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="status-select">
                                            <option value="pending" <?php echo $o['status']=='pending'?'selected':''; ?>>Pending</option>
                                            <option value="processing" <?php echo $o['status']=='processing'?'selected':''; ?>>Processing</option>
                                            <option value="shipped" <?php echo $o['status']=='shipped'?'selected':''; ?>>Shipped</option>
                                            <option value="delivered" <?php echo $o['status']=='delivered'?'selected':''; ?>>Delivered</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($o['created_at'])); ?></td>
                                <td><a href="../api/generate_invoice.php?id=<?php echo $o['id']; ?>" style="color:var(--primary);"><i class="fas fa-download"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>

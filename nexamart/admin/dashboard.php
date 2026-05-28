<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

// Stats
$total_sales = $pdo->query("SELECT SUM(final_amount) FROM orders WHERE payment_status = 'paid'")->fetchColumn() ?: 0;
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn() ?: 0;
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn() ?: 0;
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn() ?: 0;

// Sales by Category (for chart)
$stmt = $pdo->query("
    SELECT c.name, SUM(oi.price * oi.quantity) as sales
    FROM categories c
    JOIN products p ON c.id = p.category_id
    JOIN order_items oi ON p.id = oi.product_id
    GROUP BY c.id
");
$cat_data = $stmt->fetchAll();

// Recent Orders
$recent_orders = $pdo->query("
    SELECT o.*, u.name as user_name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NexaMart</title>
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar { padding: 30px; border-radius: 0 20px 20px 0; }
        .sidebar-menu { margin-top: 50px; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 15px; padding: 15px; color: var(--text-main); text-decoration: none; border-radius: 10px; margin-bottom: 10px; transition: 0.3s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: var(--primary); color: white; }
        .main-content { padding: 40px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { padding: 25px; border-radius: 20px; text-align: center; }
        .stat-card i { font-size: 2rem; color: var(--primary); margin-bottom: 15px; }
        .stat-card h3 { font-size: 1.8rem; margin: 10px 0; }
        .dashboard-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .chart-container { padding: 30px; border-radius: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid var(--glass-border); }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar glass">
            <a href="../index.php" class="logo">Nexa<span>Mart</span></a>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a>
                <a href="products.php"><i class="fas fa-box"></i> Products</a>
                <a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a>
                <a href="users.php"><i class="fas fa-users"></i> Customers</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <header style="display:flex; justify-content:space-between; align-items:center; margin-bottom:40px;">
                <h1>Dashboard Overview</h1>
                <div class="user-info">Admin: <strong><?php echo $_SESSION['user_name']; ?></strong></div>
            </header>

            <div class="stats-grid">
                <div class="stat-card glass" data-aos="fade-up">
                    <i class="fas fa-dollar-sign"></i>
                    <p class="text-muted">Total Revenue</p>
                    <h3><?php echo formatPrice($total_sales); ?></h3>
                </div>
                <div class="stat-card glass" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-shopping-cart"></i>
                    <p class="text-muted">Total Orders</p>
                    <h3><?php echo $total_orders; ?></h3>
                </div>
                <div class="stat-card glass" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-users"></i>
                    <p class="text-muted">Total Customers</p>
                    <h3><?php echo $total_users; ?></h3>
                </div>
                <div class="stat-card glass" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-boxes"></i>
                    <p class="text-muted">Total Products</p>
                    <h3><?php echo $total_products; ?></h3>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="chart-container glass" data-aos="fade-right">
                    <h3>Sales by Category</h3>
                    <canvas id="categoryChart"></canvas>
                </div>
                <div class="recent-orders glass" style="padding:30px; border-radius:20px;" data-aos="fade-left">
                    <h3>Recent Orders</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $o): ?>
                                <tr>
                                    <td>#<?php echo $o['id']; ?></td>
                                    <td><?php echo $o['user_name']; ?></td>
                                    <td><?php echo formatPrice($o['final_amount']); ?></td>
                                    <td><span style="color:var(--success);"><?php echo ucfirst($o['status']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/vendor/chart.js"></script>
    <script src="../assets/vendor/aos.js"></script>
    <script>
        AOS.init();
        const ctx = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($cat_data, 'name')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($cat_data, 'sales')); ?>,
                    backgroundColor: ['#6366f1', '#ec4899', '#f59e0b', '#10b981', '#3b82f6']
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom', labels: { color: '#64748b' } }
                }
            }
        });
    </script>
</body>
</html>

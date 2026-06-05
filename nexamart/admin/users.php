<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$stmt = $pdo->query("SELECT * FROM users WHERE role = 'customer' ORDER BY created_at DESC");
$users = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) die("CSRF Failed");
    $id = (int)$_POST['user_id'];
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$id]);
    setFlash('success', 'User deleted');
    redirect('admin/users.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - NexaMart Admin</title>
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar { padding: 30px; border-radius: 0 20px 20px 0; }
        .main-content { padding: 40px; }
        .table-card { padding: 30px; border-radius: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid var(--glass-border); }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar glass">
            <a href="../index.php" class="logo">Nexa<span>Mart</span></a>
            <div class="sidebar-menu" style="margin-top:50px;">
                <a href="dashboard.php" style="display:flex; align-items:center; gap:15px; padding:15px; color:var(--text-main); text-decoration:none;"><i class="fas fa-th-large"></i> Dashboard</a>
                <a href="products.php" style="display:flex; align-items:center; gap:15px; padding:15px; color:var(--text-main); text-decoration:none;"><i class="fas fa-box"></i> Products</a>
                <a href="orders.php" style="display:flex; align-items:center; gap:15px; padding:15px; color:var(--text-main); text-decoration:none;"><i class="fas fa-shopping-bag"></i> Orders</a>
                <a href="users.php" style="display:flex; align-items:center; gap:15px; padding:15px; background:var(--primary); color:white; text-decoration:none; border-radius:10px;"><i class="fas fa-users"></i> Customers</a>
            </div>
        </aside>
        <main class="main-content">
            <h1>Manage Customers</h1>
            <div class="table-card glass" style="margin-top:30px;">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Points</th>
                            <th>Joined</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <img src="../uploads/<?php echo $u['image']; ?>" class="user-avatar" onerror="this.src='../assets/images/no-image.png'">
                                        <strong><?php echo $u['name']; ?></strong>
                                    </div>
                                </td>
                                <td><?php echo $u['email']; ?></td>
                                <td><span style="color:var(--accent); font-weight:700;"><?php echo $u['loyalty_points']; ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                <td>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this user?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                        <button type="submit" name="delete_user" style="background:none; border:none; color:var(--danger); cursor:pointer;"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>

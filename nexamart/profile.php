<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch loyalty history
$stmt = $pdo->prepare("SELECT * FROM loyalty_history WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    if (isset($_POST['update_profile'])) {
        $name = sanitize($_POST['name']);
        $phone = sanitize($_POST['phone']);

        $image = $user['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $filename)) {
                $image = $filename;
            }
        }

        $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, image = ? WHERE id = ?");
        if ($stmt->execute([$name, $phone, $image, $user_id])) {
            $_SESSION['user_name'] = $name;
            setFlash('success', 'Profile updated successfully!');
            redirect('profile.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
            margin-top: 50px;
        }
        .profile-sidebar {
            padding: 30px;
            border-radius: 20px;
            text-align: center;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 4px solid var(--primary);
        }
        .points-badge {
            background: var(--accent);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
        .profile-main {
            padding: 40px;
            border-radius: 20px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid var(--glass-border);
            background: var(--glass-bg);
            color: var(--text-main);
        }
        .btn-update {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }
        .history-table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }
        .history-table th, .history-table td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid var(--glass-border);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container profile-container">
        <div class="profile-sidebar glass" data-aos="fade-right">
            <img src="uploads/<?php echo $user['image']; ?>" alt="Profile" class="profile-img">
            <h3><?php echo $user['name']; ?></h3>
            <p class="text-muted" style="margin-bottom: 10px;"><?php echo $user['email']; ?></p>
            <div class="points-badge">
                <i class="fas fa-star"></i> <?php echo $user['loyalty_points']; ?> Points
            </div>
            <div style="text-align: left; margin-top: 20px;">
                <p><strong>Referral Code:</strong></p>
                <code style="display:block; padding:10px; background:var(--glass-bg); border-radius:5px; margin-top:5px;"><?php echo $user['referral_code']; ?></code>
            </div>
        </div>

        <div class="profile-main glass" data-aos="fade-left">
            <h2>Edit Profile</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="form-row">
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="<?php echo $user['phone']; ?>">
                    </div>
                </div>
                <div class="input-group">
                    <label>Profile Image</label>
                    <input type="file" name="image">
                </div>
                <button type="submit" name="update_profile" class="btn-update">Save Changes</button>
            </form>

            <h2 style="margin-top: 50px;">Loyalty Point History</h2>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td><?php echo $row['description']; ?></td>
                            <td style="color: <?php echo $row['transaction_type'] == 'earned' ? 'var(--success)' : 'var(--danger)'; ?>">
                                <?php echo $row['transaction_type'] == 'earned' ? '+' : '-'; ?><?php echo $row['points']; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="assets/vendor/aos.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

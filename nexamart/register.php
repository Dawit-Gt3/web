<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $referral_code = 'NEXA' . strtoupper(substr(md5(uniqid()), 0, 8));
    $referred_by = sanitize($_POST['referred_by'] ?? '');

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $error = "Email already registered.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, referral_code, referred_by) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $password, $referral_code, $referred_by])) {

            // If referred by someone, give them points (example logic)
            if (!empty($referred_by)) {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE referral_code = ?");
                $stmt->execute([$referred_by]);
                $referrer = $stmt->fetch();
                if ($referrer) {
                    addLoyaltyPoints($referrer['id'], 50, "Referral bonus for inviting $name");
                }
            }

            setFlash('success', 'Registration successful! Please login.');
            redirect('login.php');
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - NexaMart</title>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
        }
        .register-card {
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
        }
        .register-card h2 { margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; text-align: left; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid var(--glass-border);
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-main);
        }
        .btn-register {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: var(--primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-register:hover { background: var(--primary-dark); }
        .links { margin-top: 20px; font-size: 0.9rem; }
        .links a { color: var(--primary); text-decoration: none; }
    </style>
</head>
<body>
    <div class="register-card glass">
        <h2>Create Account</h2>
        <?php if (isset($error)): ?>
            <p style="color: var(--danger); margin-bottom: 15px;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required placeholder="John Doe">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <div class="form-group">
                <label>Referral Code (Optional)</label>
                <input type="text" name="referred_by" placeholder="NEXA12345">
            </div>
            <button type="submit" class="btn-register">Sign Up</button>
        </form>
        <div class="links">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

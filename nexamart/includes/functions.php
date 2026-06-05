<?php
/**
 * Security and Sanitization Functions
 */

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header("Location: " . APP_URL . "/" . $path);
    exit();
}

function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function displayFlash() {
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $message = $_SESSION['flash']['message'];
        unset($_SESSION['flash']);
        echo "<script>showToast('$message', '$type');</script>";
    }
}

/**
 * Authentication Helpers
 */

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login to continue.');
        redirect('login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        setFlash('error', 'Access denied.');
        redirect('index.php');
    }
}

/**
 * Formatting Helpers
 */

function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function getImageUrl($path, $prefix = '') {
    if (empty($path)) {
        return $prefix . 'assets/images/no-image.png';
    }
    if (strpos($path, 'http') === 0) {
        return $path;
    }
    return $prefix . $path;
}

/**
 * Loyalty Points Logic
 */

function addLoyaltyPoints($userId, $amount, $description) {
    global $pdo;
    $points = floor($amount); // 1 point per $1

    $stmt = $pdo->prepare("UPDATE users SET loyalty_points = loyalty_points + ? WHERE id = ?");
    $stmt->execute([$points, $userId]);

    $stmt = $pdo->prepare("INSERT INTO loyalty_history (user_id, points, transaction_type, description) VALUES (?, ?, 'earned', ?)");
    $stmt->execute([$userId, $points, $description]);
}

/**
 * CSRF Protection
 */

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>

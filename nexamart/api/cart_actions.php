<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        if (!isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => 'login.php']);
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $product_id = (int)$_POST['product_id'];
        $variant_id = isset($_POST['variant_id']) ? (int)$_POST['variant_id'] : null;
        $quantity = (int)$_POST['quantity'];

        // Check if item already in cart
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND variant_id <=> ?");
        $stmt->execute([$user_id, $product_id, $variant_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantity, $existing['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, variant_id, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $product_id, $variant_id, $quantity]);
        }

        echo json_encode(['success' => true, 'message' => 'Product added to cart!']);
        exit;
    }

    if ($action === 'update') {
        $cart_id = (int)$_POST['cart_id'];
        $delta = (int)$_POST['delta'];

        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$delta, $cart_id, $_SESSION['user_id']]);

        // Remove if qty <= 0
        $stmt = $pdo->prepare("DELETE FROM cart WHERE quantity <= 0 AND id = ?");
        $stmt->execute([$cart_id]);

        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'remove') {
        $cart_id = (int)$_POST['cart_id'];
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $_SESSION['user_id']]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'count') {
    $count = 0;
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $res = $stmt->fetch();
        $count = $res['total'] ?? 0;
    }
    echo json_encode(['count' => $count]);
    exit;
}
?>

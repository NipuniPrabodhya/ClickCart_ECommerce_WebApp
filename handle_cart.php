<?php
require_once 'includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

verifyCsrf();
$id = (int) ($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($action === 'remove') {
    removeFromCart($id);
} elseif (in_array($action, ['add', 'update'], true)) {
    $product = getProductById($id);
    $quantity = $action === 'add'
        ? ($_SESSION['cart'][$id] ?? 0) + 1
        : filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);

    if (!$product || $quantity === false || $quantity < 1 || $quantity > $product['stock']) {
        $_SESSION['cart_notice'] = 'Please choose a quantity within the available stock.';
    } else {
        $_SESSION['cart'][$id] = $quantity;
        $_SESSION['cart_notice'] = 'Your cart has been updated.';
    }
}

header('Location: cart.php');
exit;

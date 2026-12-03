<?php
require_once 'includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    header('Location: cart.php');
    exit;
}
verifyCsrf();
$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: cart.php');
    exit;
}
$fields = ['full_name' => 100, 'phone' => 30, 'address' => 255, 'city' => 100];
$delivery = [];
foreach ($fields as $field => $limit) {
    $value = $_POST[$field] ?? '';
    if (!is_string($value) || trim($value) === '' || strlen($value) > $limit) {
        $_SESSION['checkout_error'] = 'Please enter valid delivery details.';
        header('Location: checkout.php');
        exit;
    }
    $delivery[$field] = trim($value);
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn->begin_transaction();
    $totalCents = 0;
    $items = [];
    ksort($cart);
    $lookup = $conn->prepare('SELECT id, price, stock FROM products WHERE id = ? FOR UPDATE');
    foreach ($cart as $id => $quantity) {
        $id = (int) $id;
        $quantity = (int) $quantity;
        $lookup->bind_param('i', $id);
        $lookup->execute();
        $product = $lookup->get_result()->fetch_assoc();
        if (!$product || $quantity < 1 || $quantity > $product['stock']) {
            throw new DomainException('Stock has changed. Please review your cart.');
        }
        $totalCents += (int) round($product['price'] * 100) * $quantity;
        $items[] = ['id' => $id, 'quantity' => $quantity, 'price' => $product['price']];
    }
    $total = number_format($totalCents / 100, 2, '.', '');
    $userId = (int) $_SESSION['user_id'];
    $order = $conn->prepare('INSERT INTO orders (user_id, total_amount) VALUES (?, ?)');
    $order->bind_param('is', $userId, $total);
    $order->execute();
    $orderId = $conn->insert_id;
    $shipping = $conn->prepare('INSERT INTO order_shipping (order_id, full_name, phone, address, city) VALUES (?, ?, ?, ?, ?)');
    $shipping->bind_param('issss', $orderId, $delivery['full_name'], $delivery['phone'], $delivery['address'], $delivery['city']);
    $shipping->execute();
    $line = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
    $stock = $conn->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
    foreach ($items as $item) {
        $line->bind_param('iiis', $orderId, $item['id'], $item['quantity'], $item['price']);
        $line->execute();
        $stock->bind_param('ii', $item['quantity'], $item['id']);
        $stock->execute();
    }
    $conn->commit();
    unset($_SESSION['cart']);
    $_SESSION['order_notice'] = 'Order #' . $orderId . ' placed successfully.';
    header('Location: orders.php');
    exit;
} catch (Throwable $error) {
    $conn->rollback();
    error_log($error->getMessage());
    $_SESSION['checkout_error'] = $error instanceof DomainException ? $error->getMessage() : 'Unable to place your order. Please try again.';
    header('Location: checkout.php');
    exit;
}

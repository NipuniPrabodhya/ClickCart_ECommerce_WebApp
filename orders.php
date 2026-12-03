<?php
require_once 'includes/bootstrap.php';
if (!isset($_SESSION['user_id'])) {
    $_SESSION['after_login'] = 'orders.php';
    header('Location: login.php');
    exit;
}
$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$lines = $conn->prepare('SELECT order_items.*, products.name FROM order_items LEFT JOIN products ON products.id = order_items.product_id WHERE order_id = ?');
$notice = $_SESSION['order_notice'] ?? '';
unset($_SESSION['order_notice']);
$pageTitle = 'My orders';
include 'includes/header.php';
?>
<main class="container section">
    <p class="eyebrow">MY ACCOUNT</p>
    <h1>My orders</h1>
    <p class="muted">Review purchases, order totals and current status.</p>
    <?php if ($notice): ?>
        <p class="notice" role="status"><?= escape($notice) ?></p>
    <?php endif; ?>
    <?php foreach ($orders as $order): ?>
        <?php
        $lines->bind_param('i', $order['id']);
        $lines->execute();
        $items = $lines->get_result()->fetch_all(MYSQLI_ASSOC);
        ?>
        <article class="panel order-card">
            <div class="order-heading">
                <div><h2>Order #<?= (int) $order['id'] ?></h2><p class="muted"><?= escape($order['created_at']) ?></p></div>
                <span class="order-status <?= escape($order['status']) ?>"><?= escape(ucfirst($order['status'])) ?></span>
            </div>
            <?php foreach ($items as $item): ?>
                <div class="summary-row order-line">
                    <span><?= escape($item['name'] ?? 'Product') ?> × <?= (int) $item['quantity'] ?></span>
                    <strong><?= money($item['price'] * $item['quantity']) ?></strong>
                </div>
            <?php endforeach; ?>
            <div class="summary-row total"><strong>Order total</strong><strong><?= money($order['total_amount']) ?></strong></div>
        </article>
    <?php endforeach; ?>
    <?php if (!$orders): ?>
        <div class="panel empty-state"><h2>No orders yet</h2><p>Your purchases will appear here.</p><a class="btn btn-primary" href="shop.php">Explore products</a></div>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>

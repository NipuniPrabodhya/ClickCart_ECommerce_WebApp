<?php
require_once 'includes/bootstrap.php';
if (!isset($_SESSION['user_id'])) {
    $_SESSION['after_login'] = 'checkout.php';
    header('Location: login.php');
    exit;
}
$items = getCartItems();
if (!$items) {
    header('Location: cart.php');
    exit;
}
$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}
$error = $_SESSION['checkout_error'] ?? '';
unset($_SESSION['checkout_error']);
$pageTitle = 'Checkout';
include 'includes/header.php';
?>
<main class="container section">
    <div class="steps"><a href="cart.php">01 Shopping cart</a><strong>02 Checkout</strong><span>03 Confirmation</span></div>
    <h1>Checkout</h1>
    <p class="muted">Enter your delivery details and review your order.</p>
    <?php if ($error): ?>
        <p class="error" role="alert"><?= escape($error) ?></p>
    <?php endif; ?>
    <div class="cart-layout">
        <form class="panel form-stack" method="post" action="process_order.php">
            <h2>Delivery information</h2>
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <label for="full_name">Full name</label>
            <input id="full_name" name="full_name" maxlength="100" autocomplete="name" value="<?= escape($_SESSION['user_name'] ?? '') ?>" required>
            <label for="phone">Phone number</label>
            <input id="phone" name="phone" type="tel" maxlength="30" autocomplete="tel" required>
            <label for="address">Delivery address</label>
            <textarea id="address" name="address" maxlength="255" autocomplete="street-address" required></textarea>
            <label for="city">City</label>
            <input id="city" name="city" maxlength="100" autocomplete="address-level2" required>
            <h2>Payment method</h2>
            <p class="payment-option">Cash on delivery — no online payment required</p>
            <button class="btn btn-primary" type="submit">Place order · <?= money($total) ?></button>
        </form>
        <aside class="panel summary">
            <h2>Order summary</h2>
            <?php foreach ($items as $item): ?>
                <div class="summary-row">
                    <span><?= escape($item['name']) ?> × <?= (int) $item['quantity'] ?></span>
                    <strong><?= money($item['price'] * $item['quantity']) ?></strong>
                </div>
            <?php endforeach; ?>
            <div class="summary-row"><span>Delivery (demo)</span><span>Free</span></div>
            <div class="summary-row total"><strong>Total</strong><strong><?= money($total) ?></strong></div>
        </aside>
    </div>
</main>
<?php include 'includes/footer.php'; ?>

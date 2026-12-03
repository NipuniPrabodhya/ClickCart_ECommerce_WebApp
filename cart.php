<?php
require_once 'includes/bootstrap.php';
$items = getCartItems();
$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}
$notice = $_SESSION['cart_notice'] ?? '';
unset($_SESSION['cart_notice']);
$pageTitle = 'Shopping cart';
include 'includes/header.php';
?>
<main class="container section">
    <p class="eyebrow">YOUR BAG / CHECKOUT</p>
    <h1>Shopping cart</h1>
    <p class="muted">Review your items before checking out.</p>
    <?php if ($notice): ?>
        <p class="notice" role="status"><?= escape($notice) ?></p>
    <?php endif; ?>
    <?php if ($items): ?>
        <div class="cart-layout">
            <div class="panel cart-list">
                <?php foreach ($items as $item): ?>
                    <article class="cart-item">
                        <img onerror="this.onerror = null; this.src = 'assets/img/product-placeholder.svg';" src="<?= escape(productImage($item)) ?>" alt="<?= escape($item['name']) ?>">
                        <div class="cart-info">
                            <h3><?= escape($item['name']) ?></h3>
                            <p class="muted"><?= money($item['price']) ?> each</p>
                            <form class="quantity-form" method="post" action="handle_cart.php">
                                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <label for="quantity-<?= (int) $item['id'] ?>">Qty</label>
                                <input id="quantity-<?= (int) $item['id'] ?>" type="number" name="quantity" min="1" max="<?= (int) $item['stock'] ?>" value="<?= (int) $item['quantity'] ?>" required>
                                <button class="text-button" name="action" value="update">Update</button>
                                <button class="text-button remove" name="action" value="remove" formnovalidate>Remove</button>
                            </form>
                        </div>
                        <strong><?= money($item['price'] * $item['quantity']) ?></strong>
                    </article>
                <?php endforeach; ?>
                <a href="shop.php">&larr; Continue shopping</a>
            </div>
            <aside class="panel summary">
                <h2>Order summary</h2>
                <div class="summary-row"><span>Subtotal</span><span><?= money($total) ?></span></div>
                <div class="summary-row"><span>Shipping</span><span>Free (demo)</span></div>
                <div class="summary-row total"><strong>Total</strong><strong><?= money($total) ?></strong></div>
                <a class="btn btn-primary" href="checkout.php">Proceed to checkout</a>
            </aside>
        </div>
    <?php else: ?>
        <section class="panel empty-state">
            <h2>Your cart is empty</h2>
            <p>Explore the collection to find something you love.</p>
            <a class="btn btn-primary" href="shop.php">Start shopping</a>
        </section>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>

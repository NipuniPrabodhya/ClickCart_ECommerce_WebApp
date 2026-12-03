<?php
require_once 'includes/bootstrap.php';
$product = getProductById((int) ($_GET['id'] ?? 0));
if (!$product) {
    header('Location: shop.php');
    exit;
}
$pageTitle = $product['name'];
include 'includes/header.php';
?>
<main class="container section">
    <a class="muted" href="shop.php">&larr; Back to shop</a>
    <div class="two-column product-detail">
        <img onerror="this.onerror = null; this.src = 'assets/img/product-placeholder.svg';" class="product-image" src="<?= escape(productImage($product)) ?>" alt="<?= escape($product['name']) ?>">
        <div>
            <p class="eyebrow">THE COLLECTION</p>
            <h1><?= escape($product['name']) ?></h1>
            <p class="price"><?= money($product['price']) ?></p>
            <p><?= escape($product['description']) ?></p>
            <p class="muted"><?= (int) $product['stock'] ?> in stock</p>
            <form method="post" action="handle_cart.php">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                <button class="btn btn-primary" <?= $product['stock'] < 1 ? 'disabled' : '' ?>>Add to cart</button>
            </form>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>

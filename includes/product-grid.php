<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <article class="product-card">
            <a href="product.php?id=<?= (int) $product['id'] ?>">
                <img onerror="this.onerror = null; this.src = 'assets/img/product-placeholder.svg';" class="product-image" src="<?= escape(productImage($product)) ?>" alt="<?= escape($product['name']) ?>">
            </a>
            <div class="product-info">
                <p class="eyebrow"><?= escape($product['category_name'] ?? 'Shop') ?></p>
                <h3><?= escape($product['name']) ?></h3>
                <p class="price"><?= money($product['price']) ?></p>
                <form method="post" action="handle_cart.php">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                    <button class="btn btn-primary" <?= $product['stock'] < 1 ? 'disabled' : '' ?>><?= $product['stock'] < 1 ? 'Sold out' : 'Add to cart' ?></button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$products): ?>
        <p>No products available.</p>
    <?php endif; ?>
</div>

<?php
require_once 'includes/bootstrap.php';
$category = (int) ($_GET['category'] ?? 0);
$search = trim($_GET['q'] ?? '');
$products = getProducts(null, $category, $search);
$pageTitle = 'Shop';
include 'includes/header.php';
?>
<main class="container section">
    <p class="eyebrow">THE COLLECTION</p>
    <h1>Explore all products</h1>
    <p class="muted">Browse our collection and add your favorites to your cart.</p>
    <div class="shop-layout">
        <aside class="panel category-filter">
            <h2>Categories</h2>
            <a href="shop.php?q=<?= urlencode($search) ?>">All products</a>
            <?php foreach (getCategories() as $item): ?>
                <a class="<?= $category === (int) $item['id'] ? 'selected' : '' ?>" href="shop.php?category=<?= (int) $item['id'] ?>&amp;q=<?= urlencode($search) ?>">
                    <?= escape($item['name']) ?>
                </a>
            <?php endforeach; ?>
        </aside>
        <div>
            <p class="muted"><?= count($products) ?> products found</p>
            <?php include 'includes/product-grid.php'; ?>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>

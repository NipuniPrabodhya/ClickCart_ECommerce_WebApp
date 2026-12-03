<?php
require_once 'includes/bootstrap.php';
$products = getProducts(10);
$pageTitle = 'Home';
include 'includes/header.php';
?>
<main class="container">
    <section class="hero">
        <div class="hero-content">
            <p class="eyebrow">THE EVERYDAY EDIT</p>
            <h1>Good finds. Every day.</h1>
            <p>Explore electronics, fashion, home essentials and more. Find something for every day.</p>
            <a class="btn btn-primary" href="shop.php">Explore the collection</a>
        </div>
        <div class="hero-art"><img onerror="this.onerror = null; this.src = 'assets/img/marketplace-hero.svg';" src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1400&amp;q=85&amp;fit=crop" alt="Sample lifestyle retail store"></div>
    </section>
    <section class="section category-section" id="categories">
        <div class="section-heading">
            <h2>Shop by category</h2>
            <a href="shop.php">View all products &rarr;</a>
        </div>
        <div class="category-grid">
            <?php foreach (getCategories() as $category): ?>
                <a class="category-card" href="shop.php?category=<?= (int) $category['id'] ?>">
                    <span class="category-icon" aria-hidden="true"><?= escape(categoryIcon($category['name'])) ?></span>
                    <span><?= escape($category['name']) ?></span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="section featured-section">
        <p class="eyebrow">CURATED FOR YOU</p>
        <div class="section-heading">
            <h2>Featured collection</h2>
            <a href="shop.php">View all products &rarr;</a>
        </div>
        <?php include 'includes/product-grid.php'; ?>
    </section>
    <section class="support-banner">
        <div>
            <h2>Need a hand?</h2>
            <p>We're here to help with your shopping questions.</p>
        </div>
        <a class="btn btn-outline" href="contact.php">Contact us</a>
    </section>
</main>
<?php include 'includes/footer.php'; ?>

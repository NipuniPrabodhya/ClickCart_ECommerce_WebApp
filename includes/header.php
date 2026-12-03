<?php require_once __DIR__ . '/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($pageTitle ?? 'Home') ?> | ClickCart</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/marketplace.css">
</head>
<body>
    <header class="site-header market-header">
        <div class="market-strip">
            <div class="container strip-inner">
                <span>Your everyday marketplace</span>
                <a href="contact.php">Help &amp; customer support</a>
            </div>
        </div>
        <div class="container market-main">
            <a class="market-brand" href="index.php">
                <span class="brand-mark" aria-hidden="true">C</span>
                Click<span>Cart</span>
            </a>
            <form class="market-search" action="shop.php" method="get" role="search">
                <input type="search" name="q" aria-label="Search products" placeholder="What are you looking for?" value="<?= escape($_GET['q'] ?? '') ?>">
                <button type="submit">Search</button>
            </form>
            <div class="market-actions">
                <a href="<?= isset($_SESSION['user_id']) ? 'orders.php' : 'login.php' ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg>
                    <span><small>Your account</small><?= isset($_SESSION['user_id']) ? 'My orders' : 'Sign in' ?></span>
                </a>
                <a href="cart.php">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 3h3l3 12h11l3-9H6"/><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/></svg>
                    <span><small>Your basket</small>Cart <b class="market-count"><?= array_sum($_SESSION['cart'] ?? []) ?></b></span>
                </a>
            </div>
        </div>
        <nav class="market-nav" aria-label="Main navigation">
            <div class="container market-nav-inner">
                <details class="market-categories">
                    <summary>☰ &nbsp; All categories</summary>
                    <div class="category-menu">
                        <?php foreach (getCategories() as $category): ?>
                            <a href="shop.php?category=<?= (int) $category['id'] ?>"><?= escape($category['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
                <a href="index.php">Home</a>
                <a href="shop.php">Shop all</a>
                <a href="checkout.php">Checkout</a>
                <a href="orders.php">My orders</a>
                <a href="contact.php">Contact us</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="market-last" href="logout.php">Sign out</a>
                <?php else: ?>
                    <a class="market-last" href="register.php">Create account</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

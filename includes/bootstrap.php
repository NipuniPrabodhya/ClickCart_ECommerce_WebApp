<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

function escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf() {
    if (!hash_equals(csrfToken(), $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid form token. Please reload the page.');
    }
}

function money($amount) {
    return '$' . number_format($amount, 2);
}

function productImage($product) {
    $path = $product['image'] ?? '';
    if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'svg' && preg_match('#^assets/img/[a-zA-Z0-9_.-]+$#', $path) && is_file(__DIR__ . '/../' . $path)) {
        return $path;
    }
    if (preg_match('#^https://images\.unsplash\.com/photo-[0-9a-z-]+(?:\?.*)?$#', $path)) {
        return $path;
    }
    $name = strtolower($product['name'] ?? '');
    $category = strtolower($product['category_name'] ?? '');
    if ($category === 'watches' || in_array($name, ['royal oak gold', 'midnight series', 'the chrono luxe'], true)) {
        return 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=900&q=80&fit=crop';
    }
    // Sample catalogue photography. Local product images take priority.
    $photos = [
        'headphones' => '1505740420928-5e560c06d30e',
        'speaker' => '1608043152269-423dbba4e7e1',
        't-shirt' => '1521572163474-6864f9cf17ab',
        'backpack' => '1553062407-98eeb64c6a62',
        'sneakers' => '1542291026-7eec264c27ff',
        'lamp' => '1507473885765-e6ed057f782c',
        'bottle' => '1602143407151-7111542de6e8',
        'skincare' => '1556229010-6c3f2c9ca5f8',
        'mat' => '1601925260368-ae2f83cf8b7f',
        'watch' => '1524805444758-089113d48a6d',
    ];

    foreach ($photos as $keyword => $photoId) {
        if (strpos($name, $keyword) !== false) {
            return 'https://images.unsplash.com/photo-' . $photoId . '?w=900&q=80&fit=crop';
        }
    }
    return 'assets/img/product-placeholder.svg';
}

function categoryIcon($name) {
    $icons = ['Electronics' => '◉', 'Fashion' => '✦', 'Footwear' => '◇', 'Home & Living' => '⌂', 'Beauty' => '✿', 'Sports' => '◎', 'Watches' => '◷', 'Jewelry' => '♢', 'Accessories' => '▣'];
    return $icons[$name] ?? '＋';
}

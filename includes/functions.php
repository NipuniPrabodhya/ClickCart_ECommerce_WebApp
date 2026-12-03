<?php
require_once __DIR__ . '/../config/db.php';

function getProducts($limit = null, $category = 0, $search = "") {
    global $conn;
    $sql = "SELECT products.*, categories.name AS category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.id
            WHERE 1 = 1";
    if ($category > 0) {
        $sql .= " AND products.category_id = " . (int) $category;
    }
    if ($search !== '') {
        $sql .= " AND products.name LIKE ?";
    }
    $sql .= " ORDER BY products.id DESC";
    if ($limit) {
        $sql .= " LIMIT " . (int) $limit;
    }
    $stmt = $conn->prepare($sql);
    if ($search !== '') {
        $pattern = '%' . $search . '%';
        $stmt->bind_param('s', $pattern);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    return $products;
}

function getProductById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

// Authentication Functions
function registerUser($name, $email, $password) {
    global $conn;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);
    return $stmt->execute();
}

function loginUser($email, $password) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }
    return false;
}

// Cart Functions
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

function getCartItems() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }
    $items = [];
    foreach ($_SESSION['cart'] as $id => $qty) {
        $product = getProductById($id);
        if ($product) {
            $product['quantity'] = $qty;
            $items[] = $product;
        }
    }
    return $items;
}

function getCategories() {
    global $conn;
    $result = $conn->query("SELECT id, name FROM categories ORDER BY name");
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>

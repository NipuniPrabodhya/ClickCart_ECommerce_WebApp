<?php 
require_once 'includes/bootstrap.php';

$pageTitle = "Sign in";
$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    verifyCsrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $user = loginUser($email, $password);
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $destination = $_SESSION['after_login'] ?? 'index.php';
        unset($_SESSION['after_login']);
        if (!in_array($destination, ['checkout.php', 'orders.php', 'index.php'], true)) {
            $destination = 'index.php';
        }
        header('Location: ' . $destination);
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
include 'includes/header.php';
?>

<main class="container account-page">
    <div class="account-shell">
        <aside class="account-visual">
            <p class="eyebrow">YOUR CLICKCART ACCOUNT</p>
            <h1>Good to have you back.</h1>
            <p>Discover your next favourite find and keep track of every purchase.</p>
            <div class="account-benefits">
                <span>✓ Faster checkout</span>
                <span>✓ Your complete order history</span>
                <span>✓ A simpler shopping experience</span>
            </div>
        </aside>
        <section class="account-form">
            <p class="eyebrow">WELCOME BACK</p>
            <h2>Sign in to ClickCart</h2>
            <p class="muted">Enter your account details to continue.</p>
            <?php if ($error): ?>
                <p class="error" role="alert"><?= escape($error) ?></p>
            <?php endif; ?>
            <form method="post" action="login.php" class="modern-form">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <div class="field">
                    <label for="login-email">Email address</label>
                    <input id="login-email" type="email" name="email" autocomplete="email" placeholder="you@example.com" value="<?= escape($email) ?>" required>
                </div>
                <div class="field">
                    <label for="login-password">Password</label>
                    <div class="password-field">
                        <input id="login-password" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
                        <button type="button" id="password-toggle" aria-controls="login-password" aria-pressed="false">Show</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Sign in &rarr;</button>
            </form>
            <p class="account-register">New to ClickCart? <a href="register.php">Create an account</a></p>
            <a class="muted" href="shop.php">&larr; Continue shopping</a>
        </section>
    </div>
</main>
<?php include 'includes/footer.php'; ?>

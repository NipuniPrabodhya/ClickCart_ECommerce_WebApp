<?php
require_once 'includes/bootstrap.php';
$pageTitle = 'Contact us';
$errors = [];
$name = $email = $phone = $subject = $message = '';
$success = $_SESSION['contact_success'] ?? false;
unset($_SESSION['contact_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || strlen($name) > 100) {
        $errors[] = 'Enter a name of up to 100 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($phone) > 30) {
        $errors[] = 'Phone number is too long.';
    }
    if ($subject === '' || strlen($subject) > 150) {
        $errors[] = 'Enter a subject of up to 150 characters.';
    }
    if ($message === '' || strlen($message) > 5000) {
        $errors[] = 'Enter a message of up to 5000 characters.';
    }
    if (!$errors) {
        try {
            $stmt = $conn->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
            $stmt->execute();
            $_SESSION['contact_success'] = true;
            header('Location: contact.php');
            exit;
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
            $errors[] = 'Your message could not be saved. Please try again.';
        }
    }
}
include 'includes/header.php';
?>
<main class="container care-page">
    <section class="care-hero">
        <p class="eyebrow">CLICKCART / CUSTOMER CARE</p>
        <h1>How can we help?</h1>
        <p>From finding the right product to questions about your purchase, we are here to help.</p>
    </section>
    <div class="care-shortcuts">
        <a href="orders.php"><strong>01 &nbsp; Order support</strong><span>Find your purchases and order status &rarr;</span></a>
        <a href="shop.php"><strong>02 &nbsp; Product questions</strong><span>Explore our product catalogue &rarr;</span></a>
        <a href="#contact-form"><strong>03 &nbsp; Get in touch</strong><span>Send a message to our team &rarr;</span></a>
    </div>
    <div class="care-content">
        <aside class="care-info">
            <p class="eyebrow">LET'S TALK</p>
            <h2>We'd love to hear from you.</h2>
            <p>Tell us what you need help with. Include an order reference when contacting us about a purchase.</p>
            <div class="care-faq">
                <h3>Frequently asked questions</h3>
                <details><summary>Where can I see my orders?</summary><p>Sign in and open My Orders to view your purchase history.</p></details>
                <details><summary>How do I pay for my order?</summary><p>ClickCart currently supports cash on delivery.</p></details>
                <details><summary>Can I change my cart?</summary><p>Open your shopping cart to change quantities or remove products before checkout.</p></details>
            </div>
        </aside>
        <section class="account-form" id="contact-form">
            <h2>Send us a message</h2>
            <p class="muted">Fields marked * are required.</p>
            <?php if ($success): ?>
                <p class="notice" role="status">Thank you! Your message has been received.</p>
            <?php endif; ?>
            <?php if ($errors): ?>
                <ul class="error" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <form method="post" class="modern-form">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <div class="field-pair">
                    <div class="field">
                        <label for="name">Full name *</label>
                        <input id="name" name="name" autocomplete="name" placeholder="Your name" maxlength="100" value="<?= escape($name) ?>" required>
                    </div>
                    <div class="field">
                        <label for="email">Email address *</label>
                        <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" maxlength="150" value="<?= escape($email) ?>" required>
                    </div>
                </div>
                <div class="field">
                    <label for="phone">Phone (optional)</label>
                    <input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="30" value="<?= escape($phone) ?>">
                </div>
                <div class="field">
                    <label for="subject">Subject *</label>
                    <input id="subject" name="subject" placeholder="What can we help with?" maxlength="150" value="<?= escape($subject) ?>" required>
                </div>
                <div class="field">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="6" maxlength="5000" placeholder="Tell us more..." required><?= escape($message) ?></textarea>
                    <small id="message-count" class="muted"></small>
                </div>
                <button class="btn btn-primary" type="submit">Send message &rarr;</button>
            </form>
        </section>
    </div>
</main>
<?php include 'includes/footer.php'; ?>

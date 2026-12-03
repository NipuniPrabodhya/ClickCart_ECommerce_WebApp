<?php 
require_once 'includes/bootstrap.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    verifyCsrf();
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    try {
        $registered = registerUser($name, $email, $password);
    } catch (mysqli_sql_exception $exception) {
        $registered = false;
    }

    if ($registered) {
        $success = "Registration successful! You can now <a href='login.php' style='color: var(--primary-color);'>login</a>.";
    } else {
        $error = "Registration failed. Email might already exist.";
    }
}
include 'includes/header.php';
?>

<main style="padding-top: 60px; min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="auth-card" style="background: var(--bg-card); padding: 3rem; border-radius: 30px; border: 1px solid var(--glass-border); width: 100%; max-width: 450px;">
        <h2 style="text-align: center; margin-bottom: 2rem; font-size: 2.5rem;">Register</h2>
        
        <?php if($error): ?>
            <p style="color: #ff4d4d; background: rgba(255, 77, 77, 0.1); padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <?php if($success): ?>
            <p style="color: #204c40; background: rgba(77, 255, 136, 0.1); padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center;"><?php echo $success; ?></p>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Full Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 1rem; border-radius: 12px; background: #ffffff; border: 1px solid var(--glass-border); color: #20332c; outline: none;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 1rem; border-radius: 12px; background: #ffffff; border: 1px solid var(--glass-border); color: #20332c; outline: none;">
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 1rem; border-radius: 12px; background: #ffffff; border: 1px solid var(--glass-border); color: #20332c; outline: none;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Create Account</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
            Already have an account? <a href="login.php" style="color: var(--primary-color);">Login here</a>
        </p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

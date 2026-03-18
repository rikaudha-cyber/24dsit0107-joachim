<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/AuthController.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $auth->register();
}

include 'views/layouts/header.php';
?>

<section class="auth-section container" style="margin: 80px auto; max-width: 500px;">
    <div class="auth-card" style="padding: 40px; background: var(--accent-color); border-radius: 12px; box-shadow: var(--shadow);">
        <h2 class="font-elegant" style="text-align: center; margin-bottom: 10px;">Create Account</h2>
        <p style="text-align: center; color: var(--light-text); margin-bottom: 30px;">Join the Joachim's fashion community</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Full Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Phone Number</label>
                <input type="tel" name="phone" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div class="form-group" style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <button type="submit" class="btn btn-gold" style="width: 100%;">Create Account</button>
        </form>

        <p style="text-align: center; margin-top: 25px; font-size: 14px;">
            Already have an account? <a href="login.php" style="color: var(--secondary-color); font-weight: 600;">Sign In</a>
        </p>
    </div>
</section>

<?php include 'views/layouts/footer.php'; ?>

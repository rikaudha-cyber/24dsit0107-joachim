<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/AuthController.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $auth->login();
}

include 'views/layouts/header.php';
?>

<section class="auth-section container" style="margin: 80px auto; max-width: 450px;">
    <div class="auth-card" style="padding: 40px; background: var(--accent-color); border-radius: 12px; box-shadow: var(--shadow);">
        <h2 class="font-elegant" style="text-align: center; margin-bottom: 10px;">Login</h2>
        <p style="text-align: center; color: var(--light-text); margin-bottom: 30px;">Welcome back to Joachim's</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div class="form-group" style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <button type="submit" class="btn btn-gold" style="width: 100%;">Sign In</button>
        </form>

        <p style="text-align: center; margin-top: 25px; font-size: 14px;">
            Don't have an account? <a href="register.php" style="color: var(--secondary-color); font-weight: 600;">Register here</a>
        </p>
    </div>
</section>

<?php include 'views/layouts/footer.php'; ?>

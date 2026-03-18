<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/CartController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cartController = new CartController();
$cartItems = $cartController->getCart();
if (empty($cartItems)) {
    header("Location: shop.php");
    exit();
}

$total = 0;
foreach ($cartItems as $item) $total += $item['subtotal'];

include 'views/layouts/header.php';
?>

<section class="checkout-section container" style="margin-top: 60px;">
    <h1 class="font-elegant" style="text-align: center; margin-bottom: 50px;">Secure Checkout</h1>

    <div class="checkout-container" style="display: flex; gap: 60px;">
        <div class="checkout-form" style="flex: 2;">
            <h4 class="font-elegant" style="font-size: 1.5rem; margin-bottom: 30px;">Billing & Shipping Details</h4>
            <form action="process-order.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 8px;">Full Name</label>
                        <input type="text" name="name" value="<?php echo $_SESSION['user_name']; ?>" required style="padding: 12px; border: 1px solid #ddd; border-radius: 4px; width: 100%;">
                    </div>
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 8px;">Email Address</label>
                        <input type="email" name="email" required style="padding: 12px; border: 1px solid #ddd; border-radius: 4px; width: 100%;">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px;">Street Address</label>
                    <input type="text" name="address" required style="padding: 12px; border: 1px solid #ddd; border-radius: 4px; width: 100%;">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px;">
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 8px;">City</label>
                        <input type="text" name="city" required style="padding: 12px; border: 1px solid #ddd; border-radius: 4px; width: 100%;">
                    </div>
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 8px;">Phone Number</label>
                        <input type="tel" name="phone" required style="padding: 12px; border: 1px solid #ddd; border-radius: 4px; width: 100%;">
                    </div>
                </div>

                <h4 class="font-elegant" style="font-size: 1.5rem; margin-bottom: 30px;">Payment Method</h4>
                <div class="payment-methods" style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 40px;">
                    <label style="border: 1px solid #eee; padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 15px; cursor: pointer;">
                        <input type="radio" name="payment_method" value="Mobile Money" checked>
                        <span>MTN / Airtel Mobile Money</span>
                        <img src="https://via.placeholder.com/50x30?text=MoMo" style="margin-left: auto;">
                    </label>
                    <label style="border: 1px solid #eee; padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 15px; cursor: pointer;">
                        <input type="radio" name="payment_method" value="PayPal">
                        <span>PayPal</span>
                        <img src="https://via.placeholder.com/50x30?text=PayPal" style="margin-left: auto;">
                    </label>
                    <label style="border: 1px solid #eee; padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 15px; cursor: pointer;">
                        <input type="radio" name="payment_method" value="Cash On Delivery">
                        <span>Cash On Delivery</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-gold" style="width: 100%; padding: 20px; font-size: 1.1rem; font-weight: 600;">Place Order Now</button>
            </form>
        </div>

        <div class="order-summary" style="flex: 1; border: 1px solid #eee; padding: 30px; border-radius: 12px; height: fit-content;">
            <h4 class="font-elegant" style="font-size: 1.3rem; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px;">Your Order</h4>
            <div class="order-items-mini">
                <?php foreach ($cartItems as $item): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px;">
                        <span><?php echo $item['name']; ?> x <?php echo $item['quantity']; ?></span>
                        <span style="font-weight: 500;">$<?php echo number_format($item['subtotal'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #eee;">
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 1.2rem;">
                    <span>Total</span>
                    <span style="color: var(--secondary-color);">$<?php echo number_format($total, 2); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'views/layouts/footer.php'; ?>

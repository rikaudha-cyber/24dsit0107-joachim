<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/CartController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cartController = new CartController();
$cartItems = $cartController->getCart();
$total = 0;

include 'views/layouts/header.php';
?>

<section class="cart-section container" style="margin-top: 60px;">
    <h1 class="font-elegant" style="text-align: center; margin-bottom: 50px;">Your Shopping Bag</h1>

    <?php if (empty($cartItems)): ?>
        <div style="text-align: center; padding: 100px 0;">
            <h3>Your cart is empty.</h3>
            <a href="shop.php" class="btn btn-gold" style="margin-top: 20px;">Return To Shop</a>
        </div>
    <?php else: ?>
        <div class="cart-container" style="display: flex; gap: 40px;">
            <div class="cart-items" style="flex: 2;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #eee; text-align: left; color: var(--light-text); text-transform: uppercase; font-size: 13px;">
                            <th style="padding: 15px 0;">Product</th>
                            <th style="padding: 15px 0;">Price</th>
                            <th style="padding: 15px 0;">Quantity</th>
                            <th style="padding: 15px 0; text-align: right;">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): $total += $item['subtotal']; ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 25px 0; display: flex; align-items: center; gap: 20px;">
                                    <img src="<?php echo ASSETS_URL; ?>/images/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" style="width: 80px; height: 100px; object-fit: cover; border-radius: 4px;">
                                    <p style="font-weight: 500;"><?php echo $item['name']; ?></p>
                                </td>
                                <td style="padding: 25px 0;">$<?php echo number_format($item['price'], 2); ?></td>
                                <td style="padding: 25px 0;"><?php echo $item['quantity']; ?></td>
                                <td style="padding: 25px 0; text-align: right; font-weight: 600;">$<?php echo number_format($item['subtotal'], 2); ?></td>
                                <td style="padding: 25px 0; text-align: right;">
                                    <button class="remove-btn" data-cart-id="<?php echo $item['id']; ?>" style="border: none; background: none; cursor: pointer; color: #999;"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <aside class="cart-summary" style="flex: 1; background: var(--accent-color); padding: 30px; border-radius: 8px; height: fit-content;">
                <h4 class="font-elegant" style="font-size: 1.5rem; margin-bottom: 25px;">Order Summary</h4>
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span>Subtotal</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span>Shipping</span>
                    <span>$0.00</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 25px; padding-top: 15px; border-top: 1px solid #ddd; font-weight: 700; font-size: 1.2rem;">
                    <span>Total</span>
                    <span style="color: var(--secondary-color);">$<?php echo number_format($total, 2); ?></span>
                </div>
                <a href="checkout.php" class="btn btn-gold" style="width: 100%; text-align: center; margin-top: 30px;">Proceed To Checkout</a>
                <div style="margin-top: 20px; color: var(--light-text); font-size: 13px; text-align: center;">
                    <p><i class="fa fa-lock"></i> Secure Checkout</p>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</section>

<?php include 'views/layouts/footer.php'; ?>

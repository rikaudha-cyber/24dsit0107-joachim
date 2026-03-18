<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/models/Order.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->connect();
    $orderModel = new Order($db);
    $cartController = new CartController();
    $cartItems = $cartController->getCart();

    if (empty($cartItems)) {
        header("Location: shop.php");
        exit();
    }

    $total = 0;
    foreach ($cartItems as $item) $total += $item['subtotal'];
    $payment_method = $_POST['payment_method'] ?? 'Cash On Delivery';

    $order_id = $orderModel->create($_SESSION['user_id'], $total, $payment_method, $cartItems);

    if ($order_id) {
        $cartModel = new Cart($db);
        $cartModel->clear($_SESSION['user_id']);
        $_SESSION['success'] = "Thank you! Your order #JB-$order_id has been placed.";
        header("Location: profile.php");
    } else {
        $_SESSION['error'] = "Something went wrong while processing your order.";
        header("Location: checkout.php");
    }
    exit();
}
?>

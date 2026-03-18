<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Cart.php';

class CartController {
    private $cartModel;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->cartModel = new Cart($db);
    }

    public function add() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Please login to add to cart.']);
            return;
        }

        $product_id = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;

        if ($product_id && $this->cartModel->add($_SESSION['user_id'], $product_id, $quantity)) {
            echo json_encode(['status' => 'success', 'message' => 'Product added to cart!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add product.']);
        }
    }

    public function getCart() {
        if (!isset($_SESSION['user_id'])) {
            return [];
        }
        return $this->cartModel->getItems($_SESSION['user_id']);
    }

    public function remove() {
        $cart_id = $_POST['cart_id'] ?? null;
        if ($cart_id && $this->cartModel->remove($cart_id)) {
            echo json_encode(['status' => 'success', 'message' => 'Item removed.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to remove item.']);
        }
    }
}
?>

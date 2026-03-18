<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class AdminController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: " . BASE_URL . "/login.php");
            exit();
        }
        $database = new Database();
        $db = $database->connect();
        $this->productModel = new Product($db);
        $this->categoryModel = new Category($db);
    }

    public function getDashboardStats() {
        // Mock stats for now
        return [
            'total_sales' => 1250.50,
            'total_orders' => 15,
            'total_customers' => 45,
            'low_stock' => 3
        ];
    }

    public function listProducts() {
        return $this->productModel->getAll();
    }

    public function addProduct() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageName = 'placeholder.jpg';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $imageName = time() . '_' . $_FILES['image']['name'];
                move_uploaded_file($_FILES['image']['tmp_name'], ABS_PATH . '/assets/images/' . $imageName);
            }

            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'category_id' => $_POST['category_id'],
                'stock' => $_POST['stock'],
                'image' => $imageName,
                'size' => $_POST['size'],
                'color' => $_POST['color']
            ];

            if ($this->productModel->add($data)) {
                $_SESSION['success'] = "Product added successfully!";
                header("Location: products.php");
                exit();
            }
        }
    }
}
?>

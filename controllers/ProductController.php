<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->productModel = new Product($db);
        $this->categoryModel = new Category($db);
    }

    public function index() {
        $featuredProducts = $this->productModel->getFeatured(8);
        $categories = $this->categoryModel->getAll();
        return [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories
        ];
    }

    public function shop($category_id = null, $search = null) {
        $products = $this->productModel->getAll($category_id, $search);
        $categories = $this->categoryModel->getAll();
        return [
            'products' => $products,
            'categories' => $categories
        ];
    }

    public function show($id) {
        $product = $this->productModel->getById($id);
        if (!$product) {
            header("Location: " . BASE_URL . "/shop.php");
            exit();
        }
        return $product;
    }
}
?>

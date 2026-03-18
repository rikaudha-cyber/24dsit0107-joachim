<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/ProductController.php';

$productController = new ProductController();
$data = $productController->index();
$featuredProducts = $data['featuredProducts'];
$categories = $data['categories'];

include 'views/home.php';
?>

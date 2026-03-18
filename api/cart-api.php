<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/CartController.php';

header('Content-Type: application/json');

$cartController = new CartController();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $cartController->add();
        break;
    case 'remove':
        $cartController->remove();
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
}
?>

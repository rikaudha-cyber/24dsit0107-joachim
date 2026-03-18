<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../models/Order.php';

$admin = new AdminController();
$database = new Database();
$db = $database->connect();
$orderModel = new Order($db);

// Simple fetch all orders (could be added to AdminController)
$sql = "SELECT o.*, u.name as customer_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute();
$orders = $stmt->fetchAll();

include 'header.php';
?>

<div class="admin-content" style="padding: 40px;">
    <h1 class="font-elegant" style="margin-bottom: 40px;">Order Management</h1>

    <div class="product-table-container" style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8f9fa;">
                <tr style="text-align: left; border-bottom: 2px solid #eee;">
                    <th style="padding: 20px;">Order ID</th>
                    <th style="padding: 20px;">Customer</th>
                    <th style="padding: 20px;">Total</th>
                    <th style="padding: 20px;">Method</th>
                    <th style="padding: 20px;">Status</th>
                    <th style="padding: 20px;">Date</th>
                    <th style="padding: 20px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" style="padding: 30px; text-align: center; color: var(--light-text);">No orders found.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px 20px; font-weight: 600;">#JB-<?php echo $o['id']; ?></td>
                            <td style="padding: 15px 20px;"><?php echo $o['customer_name']; ?></td>
                            <td style="padding: 15px 20px;">$<?php echo number_format($o['total_price'], 2); ?></td>
                            <td style="padding: 15px 20px;"><?php echo $o['payment_method']; ?></td>
                            <td style="padding: 15px 20px;">
                                <span style="padding: 4px 10px; border-radius: 20px; font-size: 12px; background: #eee;">
                                    <?php echo ucfirst($o['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 15px 20px;"><?php echo date('M d, Y', strtotime($o['created_at'])); ?></td>
                            <td style="padding: 15px 20px;">
                                <a href="#" style="color: var(--secondary-color);"><i class="fa fa-eye"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>

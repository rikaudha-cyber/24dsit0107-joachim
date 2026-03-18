<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Order.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->connect();
$orderModel = new Order($db);
$orders = $orderModel->getByUser($_SESSION['user_id']);

include 'views/layouts/header.php';
?>

<section class="profile-section container" style="margin-top: 60px;">
    <div style="display: flex; gap: 60px;">
        <aside style="width: 250px;">
            <div style="background: var(--accent-color); padding: 30px; border-radius: 8px;">
                <h3 class="font-elegant" style="margin-bottom: 20px;"><?php echo $_SESSION['user_name']; ?></h3>
                <ul style="display: flex; flex-direction: column; gap: 15px;">
                    <li><a href="#" style="color: var(--secondary-color); font-weight: 600;">Order History</a></li>
                    <li><a href="#">Account Settings</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </aside>

        <div style="flex-grow: 1;">
            <h2 class="font-elegant" style="margin-bottom: 30px;">Your Orders</h2>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 30px;">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (empty($orders)): ?>
                <p>You haven't placed any orders yet.</p>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach ($orders as $o): ?>
                        <div style="border: 1px solid #eee; border-radius: 8px; padding: 25px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <p style="font-weight: 600; margin-bottom: 5px;">Order #JB-<?php echo $o['id']; ?></p>
                                <p style="font-size: 14px; color: var(--light-text);"><?php echo date('F d, Y', strtotime($o['created_at'])); ?> | Total: $<?php echo number_format($o['total_price'], 2); ?></p>
                            </div>
                            <div>
                                <span style="padding: 5px 15px; border-radius: 20px; background: #eee; font-size: 13px;"><?php echo ucfirst($o['status']); ?></span>
                                <a href="#" style="margin-left: 20px; color: var(--secondary-color);"><i class="fa fa-chevron-right"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'views/layouts/footer.php'; ?>

<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AdminController.php';

$admin = new AdminController();
$stats = $admin->getDashboardStats();

include 'header.php'; // Admin specific header
?>

<div class="admin-content" style="padding: 40px;">
    <h1 class="font-elegant" style="margin-bottom: 30px;">Dashboard Overview</h1>
    
    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 50px;">
        <div class="stat-card" style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow); border-left: 4px solid var(--secondary-color);">
            <p style="color: var(--light-text); font-size: 14px; text-transform: uppercase;">Total Sales</p>
            <h2 style="font-size: 2rem;">$<?php echo number_format($stats['total_sales'], 2); ?></h2>
        </div>
        <div class="stat-card" style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow); border-left: 4px solid #2ecc71;">
            <p style="color: var(--light-text); font-size: 14px; text-transform: uppercase;">Orders</p>
            <h2 style="font-size: 2rem;"><?php echo $stats['total_orders']; ?></h2>
        </div>
        <div class="stat-card" style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow); border-left: 4px solid #3498db;">
            <p style="color: var(--light-text); font-size: 14px; text-transform: uppercase;">Customers</p>
            <h2 style="font-size: 2rem;"><?php echo $stats['total_customers']; ?></h2>
        </div>
        <div class="stat-card" style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow); border-left: 4px solid #e74c3c;">
            <p style="color: var(--light-text); font-size: 14px; text-transform: uppercase;">Low Stock</p>
            <h2 style="font-size: 2rem;"><?php echo $stats['low_stock']; ?></h2>
        </div>
    </div>

    <div class="recent-orders" style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
        <h3 class="font-elegant" style="margin-bottom: 20px;">Recent Activity</h3>
        <p style="color: var(--light-text);">No recent orders available to display.</p>
    </div>
</div>

<?php include 'footer.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Joachim's Boutique</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #2c3e50; color: white; flex-shrink: 0; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid #3e4f5f; }
        .sidebar-nav { padding: 20px 0; }
        .sidebar-nav a { display: block; padding: 15px 25px; color: #adb5bd; transition: all 0.2s; border-left: 3px solid transparent; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: #1e2b37; color: white; border-left-color: var(--secondary-color); }
        .sidebar-nav i { margin-right: 12px; width: 20px; }
        main { flex-grow: 1; overflow-y: auto; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3 class="logo" style="color: white; margin-bottom: 0;">JB Admin</h3>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active"><i class="fa fa-tachometer-alt"></i> Dashboard</a>
            <a href="products.php"><i class="fa fa-box"></i> Products</a>
            <a href="orders.php"><i class="fa fa-shopping-cart"></i> Orders</a>
            <a href="customers.php"><i class="fa fa-users"></i> Customers</a>
            <a href="../index.php" style="margin-top: 50px; border-top: 1px solid #3e4f5f;"><i class="fa fa-eye"></i> View Site</a>
            <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>
    <main>

<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Elegant Fashion Boutique</title>
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="<?php echo BASE_URL; ?>/index.php" class="logo">Joachim's</a>
                
                <ul class="nav-links">
                    <li><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/shop.php">Shop</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/shop.php?category=1">Men</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/shop.php?category=2">Women</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/shop.php?category=3">Shoes</a></li>
                </ul>

                <div class="nav-icons">
                    <a href="#"><i class="fa fa-search"></i></a>
                    <a href="<?php echo BASE_URL; ?>/cart.php" class="cart-icon">
                        <i class="fa fa-shopping-bag"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="user-menu">
                            <a href="<?php echo BASE_URL; ?>/profile.php"><i class="fa fa-user"></i> <?php echo explode(' ', $_SESSION['user_name'])[0]; ?></a>
                            <a href="<?php echo BASE_URL; ?>/logout.php" style="margin-left: 10px;"><i class="fa fa-sign-out"></i></a>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>/login.php"><i class="fa fa-user-circle"></i></a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    <main>

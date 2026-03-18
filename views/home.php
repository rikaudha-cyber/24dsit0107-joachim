<?php include 'layouts/header.php'; ?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Elegance In Every Detail</h1>
            <p style="font-size: 1.2rem; margin-bottom: 30px; letter-spacing: 1px;">Discover our exclusive collection of premium fashion.</p>
            <a href="shop.php" class="btn btn-gold">Shop The Collection</a>
        </div>
    </div>
</section>

<section class="featured-categories container">
    <div class="section-title">
        <h2>Shop By Category</h2>
        <p>Explore our curated selections</p>
    </div>
    
    <div class="product-grid" style="grid-template-columns: repeat(4, 1fr);">
        <?php foreach ($categories as $cat): ?>
            <a href="shop.php?category=<?php echo $cat['id']; ?>" class="category-card" style="text-align: center; padding: 20px; border: 1px solid #eee; border-radius: 8px;">
                <h3 class="font-elegant"><?php echo $cat['name']; ?></h3>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="featured-products container">
    <div class="section-title">
        <h2>Featured Arrivals</h2>
        <p>Hand-picked for the modern trendsetter</p>
    </div>

    <div class="product-grid">
        <?php if (empty($featuredProducts)): ?>
            <p style="grid-column: 1/-1; text-align: center;">No products found. Add some in the admin panel!</p>
        <?php else: ?>
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <div class="product-img">
                        <img src="<?php echo ASSETS_URL; ?>/images/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info">
                        <p class="product-category"><?php echo $product['category_name']; ?></p>
                        <h3 class="product-name"><a href="product-details.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a></h3>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div style="text-align: center; margin-top: 50px;">
        <a href="shop.php" class="btn">View All Products</a>
    </div>
</section>

<?php include 'layouts/footer.php'; ?>

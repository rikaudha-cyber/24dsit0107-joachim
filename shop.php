<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/ProductController.php';

$category_id = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;

$productController = new ProductController();
$data = $productController->shop($category_id, $search);
$products = $data['products'];
$categories = $data['categories'];

include 'views/layouts/header.php';
?>

<section class="shop-header container" style="margin-top: 40px; text-align: center;">
    <h1 class="font-elegant">The Shop</h1>
    <p>Browse our exquisite collection</p>
</section>

<section class="shop-main container" style="display: flex; gap: 40px; margin-top: 50px;">
    <!-- Sidebar Filters -->
    <aside class="shop-sidebar" style="width: 250px; flex-shrink: 0;">
        <div class="filter-group" style="margin-bottom: 30px;">
            <h4 style="margin-bottom: 15px; border-bottom: 2px solid var(--secondary-color); display: inline-block;">Categories</h4>
            <ul class="filter-list">
                <li><a href="shop.php" style="<?php echo !$category_id ? 'color: var(--secondary-color); font-weight: 600;' : ''; ?>">All Categories</a></li>
                <?php foreach ($categories as $cat): ?>
                    <li><a href="shop.php?category=<?php echo $cat['id']; ?>" style="<?php echo $category_id == $cat['id'] ? 'color: var(--secondary-color); font-weight: 600;' : ''; ?>"><?php echo $cat['name']; ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="filter-group">
            <h4 style="margin-bottom: 15px; border-bottom: 2px solid var(--secondary-color); display: inline-block;">Price Range</h4>
            <ul class="filter-list">
                <li><a href="#">Under $50</a></li>
                <li><a href="#">$50 - $100</a></li>
                <li><a href="#">$100 - $200</a></li>
                <li><a href="#">Over $200</a></li>
            </ul>
        </div>
    </aside>

    <!-- Product Grid -->
    <div class="shop-content" style="flex-grow: 1;">
        <div class="shop-meta" style="display: flex; justify-content: space-between; margin-bottom: 30px;">
            <p>Showing <?php echo count($products); ?> products</p>
            <div class="sort-by">
                <select style="padding: 5px; border: 1px solid #ddd;">
                    <option>Default Sorting</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Newest First</option>
                </select>
            </div>
        </div>

        <div class="product-grid">
            <?php if (empty($products)): ?>
                <p>No products found matching your criteria.</p>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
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
    </div>
</section>

<style>
.filter-list li { margin-bottom: 10px; }
.filter-list a { color: var(--light-text); font-size: 14px; }
.filter-list a:hover { color: var(--secondary-color); }
</style>

<?php include 'views/layouts/footer.php'; ?>

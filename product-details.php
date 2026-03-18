<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/ProductController.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: shop.php");
    exit();
}

$productController = new ProductController();
$product = $productController->show($id);

include 'views/layouts/header.php';
?>

<section class="product-details container" style="margin-top: 60px; display: flex; gap: 60px;">
    <div class="product-gallery" style="flex: 1;">
        <div class="main-img" style="border: 1px solid #eee; border-radius: 12px; overflow: hidden; height: 600px;">
            <img src="<?php echo ASSETS_URL; ?>/images/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    </div>

    <div class="product-info-panel" style="flex: 1;">
        <p class="product-category" style="color: var(--secondary-color); font-weight: 600; letter-spacing: 1px; margin-bottom: 10px;"><?php echo $product['category_name']; ?></p>
        <h1 class="font-elegant" style="font-size: 3rem; margin-bottom: 20px;"><?php echo $product['name']; ?></h1>
        <p class="product-price" style="font-size: 2rem; font-weight: 500; margin-bottom: 30px;">$<?php echo number_format($product['price'], 2); ?></p>
        
        <div class="product-description" style="margin-bottom: 40px; color: var(--light-text); line-height: 1.8;">
            <p><?php echo nl2br($product['description']); ?></p>
        </div>

        <div class="product-options" style="margin-bottom: 40px;">
            <div class="option-group" style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 10px;">Size</label>
                <div class="size-selector" style="display: flex; gap: 10px;">
                    <?php 
                    $sizes = explode(',', $product['size']); 
                    foreach ($sizes as $size): 
                    ?>
                        <span style="padding: 10px 20px; border: 1px solid #ddd; cursor: pointer; border-radius: 4px;"><?php echo trim($size); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="add-to-cart-container" style="display: flex; gap: 20px; align-items: center;">
            <div class="quantity-input" style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 4px;">
                <button onclick="decrementQty()" style="padding: 15px; border: none; background: none; cursor: pointer;">-</button>
                <input type="number" id="quantity" value="1" min="1" style="width: 50px; text-align: center; border: none; font-size: 1.1rem; padding: 10px 0;">
                <button onclick="incrementQty()" style="padding: 15px; border: none; background: none; cursor: pointer;">+</button>
            </div>
            <button class="btn btn-gold add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>" style="flex-grow: 1; padding: 20px;">Add To Cart</button>
        </div>

        <div class="product-meta" style="margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px; font-size: 14px; color: var(--light-text);">
            <p>SKU: JB-<?php echo str_pad($product['id'], 5, '0', STR_PAD_LEFT); ?></p>
            <p>Availability: <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?></p>
        </div>
    </div>
</section>

<script>
function incrementQty() {
    const qty = document.getElementById('quantity');
    qty.value = parseInt(qty.value) + 1;
}
function decrementQty() {
    const qty = document.getElementById('quantity');
    if (parseInt(qty.value) > 1) {
        qty.value = parseInt(qty.value) - 1;
    }
}
</script>

<?php include 'views/layouts/footer.php'; ?>

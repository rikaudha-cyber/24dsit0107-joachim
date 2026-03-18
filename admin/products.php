<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AdminController.php';

$admin = new AdminController();
$products = $admin->listProducts();
$categories = (new Category((new Database())->connect()))->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin->addProduct();
}

include 'header.php';
?>

<div class="admin-content" style="padding: 40px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <h1 class="font-elegant">Product Management</h1>
        <button onclick="document.getElementById('add-product-modal').style.display='block'" class="btn btn-gold"><i class="fa fa-plus"></i> Add New Product</button>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 30px;">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <div class="product-table-container" style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8f9fa;">
                <tr style="text-align: left; border-bottom: 2px solid #eee;">
                    <th style="padding: 20px;">Image</th>
                    <th style="padding: 20px;">Product Name</th>
                    <th style="padding: 20px;">Category</th>
                    <th style="padding: 20px;">Price</th>
                    <th style="padding: 20px;">Stock</th>
                    <th style="padding: 20px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px 20px;">
                            <img src="../assets/images/<?php echo $p['image'] ?: 'placeholder.jpg'; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td style="padding: 15px 20px; font-weight: 500;"><?php echo $p['name']; ?></td>
                        <td style="padding: 15px 20px;"><?php echo $p['category_name']; ?></td>
                        <td style="padding: 15px 20px;">$<?php echo number_format($p['price'], 2); ?></td>
                        <td style="padding: 15px 20px;">
                            <span style="padding: 4px 8px; border-radius: 4px; background: <?php echo $p['stock'] < 5 ? '#f8d7da' : '#d4edda'; ?>; color: <?php echo $p['stock'] < 5 ? '#721c24' : '#155724'; ?>;">
                                <?php echo $p['stock']; ?>
                            </span>
                        </td>
                        <td style="padding: 15px 20px;">
                            <a href="#" style="color: var(--secondary-color); margin-right: 15px;"><i class="fa fa-edit"></i></a>
                            <a href="#" style="color: #e74c3c;"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Simple Add Product Modal -->
<div id="add-product-modal" style="display:none; position: fixed; z-index: 10002; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
    <div style="background: white; margin: 5% auto; padding: 40px; width: 600px; border-radius: 12px; position: relative;">
        <span onclick="document.getElementById('add-product-modal').style.display='none'" style="position: absolute; right: 20px; top: 15px; font-size: 28px; cursor: pointer;">&times;</span>
        <h2 class="font-elegant" style="margin-bottom: 25px;">Add New Product</h2>
        <form action="products.php" method="POST" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px;">Product Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px;">Category</label>
                    <select name="category_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px;">Price ($)</label>
                    <input type="number" step="0.01" name="price" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px;">Stock Quantity</label>
                    <input type="number" name="stock" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Description</label>
                <textarea name="description" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd;"></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px;">Sizes (comma separated)</label>
                    <input type="text" name="size" placeholder="S, M, L, XL" style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px;">Product Image</label>
                    <input type="file" name="image" style="width: 100%; padding: 8px;">
                </div>
            </div>
            <button type="submit" class="btn btn-gold" style="width: 100%;">Create Product</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

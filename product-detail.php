<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
session_start();

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    redirect('products.php');
}

// دریافت اطلاعات محصول
$query = "SELECT p.*, c.name as category_name, u.name as seller_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          LEFT JOIN users u ON p.user_id = u.id 
          WHERE p.id = $product_id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    redirect('products.php');
}

// دریافت محصولات مشابه
$similar_query = "SELECT * FROM products 
                  WHERE category_id = {$product['category_id']} 
                  AND id != $product_id 
                  LIMIT 4";
$similar_result = mysqli_query($conn, $similar_query);
$similar_products = mysqli_fetch_all($similar_result, MYSQLI_ASSOC);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-4">
    <!-- دکمه بازگشت -->
    <a href="products.php" class="btn btn-outline-secondary mb-4">
        <i class="fas fa-arrow-right"></i> بازگشت به محصولات
    </a>
    
    <div class="row">
        <!-- تصویر محصول -->
        <div class="col-md-6">
            <img src="assets/images/<?php echo $product['image'] ?: 'no-image.jpg'; ?>" 
                 class="img-fluid rounded" alt="<?php echo $product['name']; ?>"
                 style="width: 100%; height: 400px; object-fit: cover;">
        </div>
        
        <!-- اطلاعات محصول -->
        <div class="col-md-6">
            <h2><?php echo $product['name']; ?></h2>
            
            <?php if($product['category_name']): ?>
            <p class="text-muted">
                <i class="fas fa-tag"></i> دسته: <?php echo $product['category_name']; ?>
            </p>
            <?php endif; ?>
            
            <div class="mb-3">
                <span class="text-primary fw-bold" style="font-size: 2rem;">
                    <?php echo number_format($product['price']); ?> تومان
                </span>
            </div>
            
            <div class="mb-3">
                <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                    <?php echo $product['stock'] > 0 ? 'موجود' : 'ناموجود'; ?>
                </span>
                <?php if($product['stock'] > 0): ?>
                <span class="text-muted">(<?php echo $product['stock']; ?> عدد در انبار)</span>
                <?php endif; ?>
            </div>
            
            <?php if($product['seller_name']): ?>
            <p><i class="fas fa-user"></i> فروشنده: <?php echo $product['seller_name']; ?></p>
            <?php endif; ?>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h5>توضیحات</h5>
                    <p><?php echo nl2br($product['description']); ?></p>
                </div>
            </div>
            
            <!-- فرم افزودن به سبد خرید -->
            <?php if($product['stock'] > 0): ?>
            <form action="cart.php" method="POST" class="row g-3">
                <input type="hidden" name="add_product" value="<?php echo $product['id']; ?>">
                <div class="col-md-4">
                    <label for="quantity" class="form-label">تعداد</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" 
                           value="1" min="1" max="<?php echo $product['stock']; ?>">
                </div>
                <div class="col-md-8 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-cart-plus"></i> افزودن به سبد خرید
                    </button>
                </div>
            </form>
            <?php else: ?>
            <button class="btn btn-secondary w-100" disabled>ناموجود</button>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- محصولات مشابه -->
    <?php if(count($similar_products) > 0): ?>
    <div class="mt-5">
        <h4>محصولات مشابه</h4>
        <div class="row">
            <?php foreach($similar_products as $similar): ?>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <img src="assets/images/<?php echo $similar['image'] ?: 'no-image.jpg'; ?>" 
                         class="card-img-top" alt="<?php echo $similar['name']; ?>"
                         style="height: 150px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title"><?php echo $similar['name']; ?></h6>
                        <p class="text-primary"><?php echo number_format($similar['price']); ?> تومان</p>
                        <a href="product-detail.php?id=<?php echo $similar['id']; ?>" 
                           class="btn btn-outline-primary btn-sm w-100">مشاهده</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
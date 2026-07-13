<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
session_start();

$featured_query = "SELECT * FROM products ORDER BY id DESC LIMIT 8";
$featured_result = mysqli_query($conn, $featured_query);
$featured_products = mysqli_fetch_all($featured_result, MYSQLI_ASSOC);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-4">
    <div class="jumbotron bg-light p-5 rounded mb-4">
        <h1 class="display-4">به فروشگاه خوش آمدید!</h1>
        <p class="lead">بهترین محصولات با بهترین قیمت‌ها</p>
        <a class="btn btn-primary btn-lg" href="products.php">مشاهده محصولات</a>
    </div>

    <h2 class="mb-4"><i class="fas fa-star text-warning"></i> محصولات ویژه</h2>
    <div class="row">
        <?php foreach($featured_products as $product): ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <img src="assets/images/<?php echo $product['image'] ?: 'no-image.jpg'; ?>" 
                     class="card-img-top" alt="<?php echo $product['name']; ?>"
                     style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $product['name']; ?></h5>
                    <p class="card-text text-truncate"><?php echo $product['description']; ?></p>
                    <p class="text-primary fw-bold"><?php echo number_format($product['price']); ?> تومان</p>
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" 
                       class="btn btn-outline-primary btn-sm">جزئیات</a>
                    <a href="cart.php?add=<?php echo $product['id']; ?>" 
                       class="btn btn-primary btn-sm">افزودن به سبد</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
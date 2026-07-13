<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
checkAuth();

$user_id = $_SESSION['user_id'];

// دریافت تراکنش‌های اخیر
$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
$orders_result = mysqli_query($conn, $orders_query);
$recent_orders = mysqli_fetch_all($orders_result, MYSQLI_ASSOC);

// دریافت محصولات اخیر کاربر
$products_query = "SELECT * FROM products WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
$products_result = mysqli_query($conn, $products_query);
$recent_products = mysqli_fetch_all($products_result, MYSQLI_ASSOC);

// آمار
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM orders WHERE user_id = $user_id) as total_orders,
    (SELECT COUNT(*) FROM products WHERE user_id = $user_id) as total_products,
    (SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE user_id = $user_id AND status != 'cancelled') as total_spent
";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-tachometer-alt"></i> داشبورد کاربر</h2>
    
    <!-- کارت‌های آماری -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">تعداد سفارش‌ها</h5>
                    <h2><?php echo $stats['total_orders']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">تعداد محصولات</h5>
                    <h2><?php echo $stats['total_products']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5 class="card-title">مجموع خرید</h5>
                    <h2><?php echo number_format($stats['total_spent']); ?> تومان</h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- تراکنش‌های اخیر -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>تراکنش‌های اخیر</h5>
                    <a href="transactions.php" class="btn btn-sm btn-outline-primary">مشاهده همه</a>
                </div>
                <div class="card-body">
                    <?php if(count($recent_orders) > 0): ?>
                    <div class="list-group">
                        <?php foreach($recent_orders as $order): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>#<?php echo $order['order_number']; ?></strong>
                                    <br>
                                    <small><?php echo date('Y/m/d', strtotime($order['created_at'])); ?></small>
                                </div>
                                <div>
                                    <span class="badge bg-<?php echo $order['status'] == 'completed' ? 'success' : ($order['status'] == 'cancelled' ? 'danger' : 'warning'); ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                    <br>
                                    <strong><?php echo number_format($order['total_price']); ?> تومان</strong>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">هیچ تراکنشی وجود ندارد</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- محصولات اخیر -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>محصولات اخیر</h5>
                    <a href="products.php" class="btn btn-sm btn-outline-primary">مشاهده همه</a>
                </div>
                <div class="card-body">
                    <?php if(count($recent_products) > 0): ?>
                    <div class="list-group">
                        <?php foreach($recent_products as $product): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong><?php echo $product['name']; ?></strong>
                                    <br>
                                    <small>تاریخ: <?php echo date('Y/m/d', strtotime($product['created_at'])); ?></small>
                                </div>
                                <div>
                                    <span class="badge bg-info"><?php echo number_format($product['price']); ?> تومان</span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">هیچ محصولی ثبت نکرده‌اید</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
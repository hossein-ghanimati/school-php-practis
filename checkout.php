<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
session_start();

// بررسی لاگین بودن
checkAuth();

// بررسی خالی نبودن سبد
if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

$error = '';
$success = '';
$user = getCurrentUser();

// محاسبه مجموع
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = escape($_POST['address']);
    $payment_method = escape($_POST['payment_method']);
    
    if (empty($address)) {
        $error = 'لطفاً آدرس خود را وارد کنید';
    } else {
        // شروع تراکنش
        mysqli_begin_transaction($conn);
        
        try {
            // ایجاد سفارش
            $order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
            $user_id = $_SESSION['user_id'];
            
            $query = "INSERT INTO orders (user_id, order_number, total_price, shipping_address, payment_method, status) 
                      VALUES ($user_id, '$order_number', $total, '$address', '$payment_method', 'pending')";
            mysqli_query($conn, $query);
            $order_id = mysqli_insert_id($conn);
            
            // اضافه کردن آیتم‌های سفارش
            foreach ($_SESSION['cart'] as $item) {
                $product_id = $item['id'];
                $quantity = $item['quantity'];
                $price = $item['price'];
                
                $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                               VALUES ($order_id, $product_id, $quantity, $price)";
                mysqli_query($conn, $item_query);
                
                // کاهش موجودی
                $update_stock = "UPDATE products SET stock = stock - $quantity WHERE id = $product_id";
                mysqli_query($conn, $update_stock);
            }
            
            mysqli_commit($conn);
            
            // خالی کردن سبد
            $_SESSION['cart'] = [];
            
            $success = 'سفارش شما با موفقیت ثبت شد. شماره سفارش: ' . $order_number;
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = 'خطا در ثبت سفارش. لطفاً مجدداً تلاش کنید.';
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-check-circle"></i> تکمیل خرید</h2>
    
    <?php if($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        <br>
        <a href="user/transactions.php" class="alert-link">مشاهده تراکنش‌ها</a>
    </div>
    <?php else: ?>
    
    <?php if($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>اطلاعات ارسال</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="address" class="form-label">آدرس کامل</label>
                            <textarea name="address" id="address" class="form-control" rows="3" required>
                                <?php echo $user['address'] ?? ''; ?>
                            </textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">روش پرداخت</label>
                            <select name="payment_method" id="payment_method" class="form-control">
                                <option value="online">پرداخت آنلاین</option>
                                <option value="card">کارت به کارت</option>
                                <option value="cash">پرداخت در محل</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check"></i> ثبت سفارش
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>خلاصه سفارش</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>تعداد اقلام:</strong>
                        <?php echo count($_SESSION['cart']); ?>
                    </div>
                    <div class="mb-3">
                        <strong>جمع کل:</strong>
                        <span class="text-primary fw-bold">
                            <?php echo number_format($total); ?> تومان
                        </span>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <strong>محصولات:</strong>
                        <ul>
                        <?php foreach($_SESSION['cart'] as $item): ?>
                            <li><?php echo $item['name']; ?> 
                                (<?php echo $item['quantity']; ?> × 
                                <?php echo number_format($item['price']); ?>)
                            </li>
                        <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
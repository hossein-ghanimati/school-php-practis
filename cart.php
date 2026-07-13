<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
session_start();

// مقداردهی اولیه سبد خرید
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// افزودن به سبد خرید
if (isset($_POST['add_product']) || isset($_GET['add'])) {
    $product_id = isset($_POST['add_product']) ? intval($_POST['add_product']) : intval($_GET['add']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // دریافت اطلاعات محصول
    $query = "SELECT id, name, price, stock FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
    
    if ($product) {
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => min($quantity, $product['stock'])
            ];
        }
    }
    redirect('cart.php');
}

// حذف از سبد خرید
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    redirect('cart.php');
}

// به‌روزرسانی تعداد
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity'] = max(1, intval($quantity));
                break;
            }
        }
    }
    redirect('cart.php');
}

// محاسبه مجموع
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-shopping-cart"></i> سبد خرید</h2>
    
    <?php if(count($_SESSION['cart']) > 0): ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>محصول</th>
                    <th>قیمت</th>
                    <th>تعداد</th>
                    <th>جمع</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <form method="POST">
                <?php foreach($_SESSION['cart'] as $item): ?>
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo number_format($item['price']); ?> تومان</td>
                    <td>
                        <input type="number" name="quantities[<?php echo $item['id']; ?>]" 
                               value="<?php echo $item['quantity']; ?>" min="1" 
                               class="form-control" style="width: 70px;">
                    </td>
                    <td><?php echo number_format($item['price'] * $item['quantity']); ?> تومان</td>
                    <td>
                        <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                           class="btn btn-danger btn-sm" onclick="return confirm('حذف شود؟')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>جمع کل:</strong></td>
                    <td><strong><?php echo number_format($total); ?> تومان</strong></td>
                    <td>
                        <button type="submit" name="update_cart" class="btn btn-warning btn-sm">
                            <i class="fas fa-sync"></i> به‌روزرسانی
                        </button>
                    </td>
                </tr>
            </tfoot>
            </form>
        </table>
    </div>
    
    <div class="d-flex justify-content-between">
        <a href="products.php" class="btn btn-outline-primary">
            <i class="fas fa-arrow-right"></i> ادامه خرید
        </a>
        <a href="checkout.php" class="btn btn-success">
            <i class="fas fa-check"></i> تکمیل خرید
        </a>
    </div>
    <?php else: ?>
    <div class="alert alert-info">
        سبد خرید شما خالی است
        <a href="products.php" class="alert-link">مشاهده محصولات</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
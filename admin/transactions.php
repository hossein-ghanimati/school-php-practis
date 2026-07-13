<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
checkAdminAuth();

// به‌روزرسانی وضعیت سفارش
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = escape($_POST['status']);
    $query = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    if (mysqli_query($conn, $query)) {
        $message = 'وضعیت سفارش بروزرسانی شد';
        $message_type = 'success';
    }
}

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 4;
$offset = ($page - 1) * $per_page;

// دریافت تعداد کل سفارشات
$count_query = "SELECT COUNT(*) as total FROM orders";
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $per_page);

// دریافت لیست سفارشات با Pagination
$query = "SELECT o.*, u.name as user_name, u.email as user_email 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          ORDER BY o.created_at DESC 
          LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-receipt"></i> مدیریت تراکنش‌ها</h2>
    
    <?php if(isset($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>شماره سفارش</th>
                    <th>کاربر</th>
                    <th>مبلغ</th>
                    <th>وضعیت</th>
                    <th>روش پرداخت</th>
                    <th>تاریخ</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($orders) > 0): ?>
                <?php foreach($orders as $order): ?>
                <tr>
                    <td><?php echo $order['id']; ?></td>
                    <td><strong><?php echo $order['order_number']; ?></strong></td>
                    <td>
                        <?php echo $order['user_name']; ?>
                        <br>
                        <small class="text-muted"><?php echo $order['user_email']; ?></small>
                    </td>
                    <td><strong><?php echo number_format($order['total_price']); ?> تومان</strong></td>
                    <td>
                        <span class="badge bg-<?php echo $order['status'] == 'completed' ? 'success' : ($order['status'] == 'cancelled' ? 'danger' : ($order['status'] == 'processing' ? 'warning' : 'secondary')); ?>">
                            <?php 
                            $status_map = [
                                'pending' => 'در انتظار',
                                'processing' => 'در حال پردازش',
                                'completed' => 'تکمیل شده',
                                'cancelled' => 'لغو شده'
                            ];
                            echo $status_map[$order['status']] ?? $order['status'];
                            ?>
                        </span>
                    </td>
                    <td><?php echo $order['payment_method'] ?: '-'; ?></td>
                    <td><?php echo date('Y/m/d H:i', strtotime($order['created_at'])); ?></td>
                    <td>
                        <form method="POST" class="d-flex gap-1">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <select name="status" class="form-control form-control-sm" style="width: 120px;">
                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>در انتظار</option>
                                <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>در حال پردازش</option>
                                <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>تکمیل شده</option>
                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>لغو شده</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-sm btn-primary">
                                <i class="fas fa-sync"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">هیچ تراکنشی وجود ندارد</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php if($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page-1; ?>">قبلی</a>
            </li>
            <?php endif; ?>
            
            <?php 
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            if($start_page > 1): ?>
                <li class="page-item"><a class="page-link" href="?page=1">1</a></li>
                <?php if($start_page > 2): ?>
                <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php for($i = $start_page; $i <= $end_page; $i++): ?>
            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
            <?php endfor; ?>
            
            <?php if($end_page < $total_pages): ?>
                <?php if($end_page < $total_pages - 1): ?>
                <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $total_pages; ?>"><?php echo $total_pages; ?></a></li>
            <?php endif; ?>
            
            <?php if($page < $total_pages): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page+1; ?>">بعدی</a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="text-center text-muted">
        نمایش <?php echo count($orders); ?> از <?php echo $total_rows; ?> تراکنش
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
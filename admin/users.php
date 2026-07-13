<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
checkAdminAuth();

$message = '';
$message_type = '';

// حذف کاربر (فقط کاربران عادی)
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    $query = "DELETE FROM users WHERE id = $user_id AND role != 'admin'";
    if (mysqli_query($conn, $query)) {
        $message = 'کاربر با موفقیت حذف شد';
        $message_type = 'success';
    } else {
        $message = 'خطا در حذف کاربر';
        $message_type = 'danger';
    }
}

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 4;
$offset = ($page - 1) * $per_page;

// دریافت تعداد کل کاربران
$count_query = "SELECT COUNT(*) as total FROM users";
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $per_page);

// دریافت لیست کاربران با Pagination
$query = "SELECT * FROM users ORDER BY created_at DESC LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-users"></i> مدیریت کاربران</h2>
    
    <?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <div class="mb-3">
        <a href="user-add.php" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> افزودن کاربر جدید
        </a>
        <span class="text-muted ms-3">تعداد کل کاربران: <?php echo $total_rows; ?></span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>نقش</th>
                    <th>تاریخ ثبت</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($users) > 0): ?>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['name']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td>
                        <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'secondary'; ?>">
                            <?php echo $user['role'] == 'admin' ? 'مدیر' : 'کاربر'; ?>
                        </span>
                    </td>
                    <td><?php echo date('Y/m/d', strtotime($user['created_at'])); ?></td>
                    <td>
                        <a href="user-edit.php?id=<?php echo $user['id']; ?>" 
                           class="btn btn-warning btn-sm" title="ویرایش">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php if($user['role'] != 'admin'): ?>
                        <a href="?delete=<?php echo $user['id']; ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('آیا از حذف این کاربر مطمئن هستید؟')" title="حذف">
                            <i class="fas fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">هیچ کاربری ثبت نشده است</td>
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
        نمایش <?php echo count($users); ?> از <?php echo $total_rows; ?> کاربر
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
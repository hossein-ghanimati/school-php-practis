<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
checkAdminAuth();

$message = '';
$message_type = '';

// حذف محصول
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    $query = "DELETE FROM products WHERE id = $product_id";
    if (mysqli_query($conn, $query)) {
        $message = 'محصول با موفقیت حذف شد';
        $message_type = 'success';
    }
}

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 4;
$offset = ($page - 1) * $per_page;

// دریافت تعداد کل محصولات
$count_query = "SELECT COUNT(*) as total FROM products";
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $per_page);

// دریافت لیست محصولات با Pagination
$query = "SELECT p.*, c.name as category_name, u.name as seller_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          LEFT JOIN users u ON p.user_id = u.id 
          ORDER BY p.id DESC 
          LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-box"></i> مدیریت محصولات</h2>
    
    <?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <div class="mb-3">
        <a href="product-edit.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> افزودن محصول جدید
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>نام</th>
                    <th>دسته</th>
                    <th>قیمت</th>
                    <th>موجودی</th>
                    <th>فروشنده</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($products) > 0): ?>
                <?php foreach($products as $product): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['category_name'] ?: '-'; ?></td>
                    <td><?php echo number_format($product['price']); ?> تومان</td>
                    <td>
                        <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                            <?php echo $product['stock']; ?>
                        </span>
                    </td>
                    <td><?php echo $product['seller_name'] ?: '-'; ?></td>
                    <td>
                        <a href="product-edit.php?id=<?php echo $product['id']; ?>" 
                           class="btn btn-warning btn-sm" title="ویرایش">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?php echo $product['id']; ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('آیا از حذف این محصول مطمئن هستید؟')" title="حذف">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">هیچ محصولی ثبت نشده است</td>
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
        نمایش <?php echo count($products); ?> از <?php echo $total_rows; ?> محصول
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
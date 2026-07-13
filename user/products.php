<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
checkAuth();

$user_id = $_SESSION['user_id'];

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 4;
$offset = ($page - 1) * $per_page;

// دریافت محصولات کاربر
$count_query = "SELECT COUNT(*) as total FROM products WHERE user_id = $user_id";
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $per_page);

$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.user_id = $user_id 
          ORDER BY p.id DESC 
          LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-box"></i> محصولات من</h2>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>نام</th>
                    <th>دسته</th>
                    <th>قیمت</th>
                    <th>موجودی</th>
                    <th>تاریخ</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($products) > 0): ?>
                <?php foreach($products as $product): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['category_name'] ?: '-'; ?></td>
                    <td><?php echo number_format($product['price']); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                            <?php echo $product['stock']; ?>
                        </span>
                    </td>
                    <td><?php echo date('Y/m/d', strtotime($product['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">هیچ محصولی ثبت نکرده‌اید</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
    <nav>
        <ul class="pagination justify-content-center">
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
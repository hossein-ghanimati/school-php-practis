<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
session_start();

// دریافت پارامترهای فیلتر
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
$search = isset($_GET['search']) ? escape($_GET['search']) : '';
$min_price = isset($_GET['min_price']) ? intval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 0;

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 4;
$offset = ($page - 1) * $per_page;

// ساخت query
$where_conditions = [];
if ($category_id > 0) {
    $where_conditions[] = "p.category_id = $category_id";
}
if (!empty($search)) {
    // اصلاح: استفاده از p.name به جای name
    $where_conditions[] = "(p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}
if ($min_price > 0) {
    $where_conditions[] = "p.price >= $min_price";
}
if ($max_price > 0) {
    $where_conditions[] = "p.price <= $max_price";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// دریافت کل محصولات برای pagination
$count_query = "SELECT COUNT(*) as total FROM products p $where_clause";
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $per_page);

// دریافت محصولات - اصلاح: مشخص کردن p.name و p.description
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          $where_clause 
          ORDER BY p.id DESC 
          LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);

// دریافت دسته‌بندی‌ها برای فیلتر
$categories = getCategories();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4"><i class="fas fa-box"></i> محصولات</h2>
    
    <!-- فیلترها -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="جستجوی محصول..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-2">
                    <select name="category" class="form-control">
                        <option value="0">همه دسته‌ها</option>
                        <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" 
                                <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="min_price" class="form-control" 
                           placeholder="قیمت از" value="<?php echo $min_price ?: ''; ?>">
                </div>
                <div class="col-md-2">
                    <input type="number" name="max_price" class="form-control" 
                           placeholder="قیمت تا" value="<?php echo $max_price ?: ''; ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> فیلتر
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- تعداد نتایج -->
    <div class="mb-3">
        <span class="text-muted"><?php echo $total_rows; ?> محصول یافت شد</span>
    </div>
    
    <!-- لیست محصولات -->
    <div class="row">
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $product): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="assets/images/<?php echo $product['image'] ?: 'no-image.jpg'; ?>" 
                         class="card-img-top" alt="<?php echo $product['name']; ?>"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text text-truncate"><?php echo $product['description']; ?></p>
                        <?php if($product['category_name']): ?>
                        <small class="text-muted">دسته: <?php echo $product['category_name']; ?></small><br>
                        <?php endif; ?>
                        <p class="text-primary fw-bold mt-2"><?php echo number_format($product['price']); ?> تومان</p>
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" 
                           class="btn btn-outline-primary btn-sm">جزئیات</a>
                        <a href="cart.php?add=<?php echo $product['id']; ?>" 
                           class="btn btn-primary btn-sm">افزودن به سبد</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">هیچ محصولی یافت نشد</div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php if($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page-1; ?>&<?php echo http_build_query(array_filter($_GET, function($k) { return $k != 'page'; }, ARRAY_FILTER_USE_KEY)); ?>">
                    قبلی
                </a>
            </li>
            <?php endif; ?>
            
            <?php 
            // نمایش صفحات با محدودیت
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            if($start_page > 1): ?>
                <li class="page-item"><a class="page-link" href="?page=1&<?php echo http_build_query(array_filter($_GET, function($k) { return $k != 'page'; }, ARRAY_FILTER_USE_KEY)); ?>">1</a></li>
                <?php if($start_page > 2): ?>
                <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php for($i = $start_page; $i <= $end_page; $i++): ?>
            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_filter($_GET, function($k) { return $k != 'page'; }, ARRAY_FILTER_USE_KEY)); ?>">
                    <?php echo $i; ?>
                </a>
            </li>
            <?php endfor; ?>
            
            <?php if($end_page < $total_pages): ?>
                <?php if($end_page < $total_pages - 1): ?>
                <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $total_pages; ?>&<?php echo http_build_query(array_filter($_GET, function($k) { return $k != 'page'; }, ARRAY_FILTER_USE_KEY)); ?>"><?php echo $total_pages; ?></a></li>
            <?php endif; ?>
            
            <?php if($page < $total_pages): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page+1; ?>&<?php echo http_build_query(array_filter($_GET, function($k) { return $k != 'page'; }, ARRAY_FILTER_USE_KEY)); ?>">
                    بعدی
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
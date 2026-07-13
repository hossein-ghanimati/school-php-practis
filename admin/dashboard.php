<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
checkAdminAuth();

// دریافت آمار کلی
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM products) as total_products,
    (SELECT COUNT(*) FROM categories) as total_categories,
    (SELECT COUNT(*) FROM orders) as total_orders,
    (SELECT COUNT(*) FROM menus WHERE parent_id IS NULL) as total_menus,
    (SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE status = 'completed') as total_revenue,
    (SELECT COUNT(*) FROM orders WHERE status = 'pending') as pending_orders,
    (SELECT COUNT(*) FROM orders WHERE status = 'processing') as processing_orders,
    (SELECT COUNT(*) FROM orders WHERE status = 'completed') as completed_orders,
    (SELECT COUNT(*) FROM orders WHERE status = 'cancelled') as cancelled_orders
";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// کاربران اخیر
$recent_users_query = "SELECT * FROM users ORDER BY created_at DESC LIMIT 5";
$recent_users_result = mysqli_query($conn, $recent_users_query);
$recent_users = mysqli_fetch_all($recent_users_result, MYSQLI_ASSOC);

// تراکنش‌های اخیر
$recent_orders_query = "SELECT o.*, u.name as user_name 
                        FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC LIMIT 5";
$recent_orders_result = mysqli_query($conn, $recent_orders_query);
$recent_orders = mysqli_fetch_all($recent_orders_result, MYSQLI_ASSOC);

// محصولات اخیر
$recent_products_query = "SELECT p.*, c.name as category_name 
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          ORDER BY p.created_at DESC LIMIT 5";
$recent_products_result = mysqli_query($conn, $recent_products_query);
$recent_products = mysqli_fetch_all($recent_products_result, MYSQLI_ASSOC);

// منوهای اخیر
$recent_menus_query = "SELECT * FROM menus ORDER BY created_at DESC LIMIT 5";
$recent_menus_result = mysqli_query($conn, $recent_menus_query);
$recent_menus = mysqli_fetch_all($recent_menus_result, MYSQLI_ASSOC);

// دسته‌بندی‌های اخیر
$recent_categories_query = "SELECT * FROM categories ORDER BY created_at DESC LIMIT 5";
$recent_categories_result = mysqli_query($conn, $recent_categories_query);
$recent_categories = mysqli_fetch_all($recent_categories_result, MYSQLI_ASSOC);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-shield-alt"></i> پنل مدیریت</h2>
    
    <!-- کارت‌های آماری -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-users" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">کاربران</h5>
                    <h2><?php echo $stats['total_users']; ?></h2>
                    <a href="users.php" class="text-white text-decoration-none">مدیریت →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-box" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">محصولات</h5>
                    <h2><?php echo $stats['total_products']; ?></h2>
                    <a href="products.php" class="text-white text-decoration-none">مدیریت →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-tags" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">دسته‌بندی‌ها</h5>
                    <h2><?php echo $stats['total_categories']; ?></h2>
                    <a href="categories.php" class="text-white text-decoration-none">مدیریت →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body text-center">
                    <i class="fas fa-bars" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">منوها</h5>
                    <h2><?php echo $stats['total_menus']; ?></h2>
                    <a href="menus.php" class="text-dark text-decoration-none">مدیریت →</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- کارت‌های آماری تراکنش‌ها -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-secondary text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-receipt" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">کل تراکنش‌ها</h5>
                    <h2><?php echo $stats['total_orders']; ?></h2>
                    <a href="transactions.php" class="text-white text-decoration-none">مشاهده →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-clock" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">در انتظار</h5>
                    <h2><?php echo $stats['pending_orders']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body text-center">
                    <i class="fas fa-spinner" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">در حال پردازش</h5>
                    <h2><?php echo $stats['processing_orders']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">تکمیل شده</h5>
                    <h2><?php echo $stats['completed_orders']; ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- درآمد کل -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-center text-white">
                    <h5>درآمد کل</h5>
                    <h1 style="font-size: 3rem;"><?php echo number_format($stats['total_revenue']); ?> تومان</h1>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- کاربران اخیر -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="fas fa-users text-primary"></i> کاربران اخیر</h5>
                    <a href="users.php" class="btn btn-sm btn-outline-primary">مشاهده همه</a>
                </div>
                <div class="card-body">
                    <?php if(count($recent_users) > 0): ?>
                    <div class="list-group">
                        <?php foreach($recent_users as $user): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo $user['name']; ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo $user['email']; ?></small>
                                </div>
                                <div>
                                    <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'secondary'; ?>">
                                        <?php echo $user['role'] == 'admin' ? 'مدیر' : 'کاربر'; ?>
                                    </span>
                                    <br>
                                    <small><?php echo date('Y/m/d', strtotime($user['created_at'])); ?></small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted text-center">هیچ کاربری ثبت نشده</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- تراکنش‌های اخیر -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="fas fa-receipt text-success"></i> تراکنش‌های اخیر</h5>
                    <a href="transactions.php" class="btn btn-sm btn-outline-primary">مشاهده همه</a>
                </div>
                <div class="card-body">
                    <?php if(count($recent_orders) > 0): ?>
                    <div class="list-group">
                        <?php foreach($recent_orders as $order): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>#<?php echo $order['order_number']; ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo $order['user_name'] ?? 'کاربر ناشناس'; ?></small>
                                </div>
                                <div class="text-end">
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
                                    <br>
                                    <strong><?php echo number_format($order['total_price']); ?> تومان</strong>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted text-center">هیچ تراکنشی وجود ندارد</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- محصولات اخیر -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="fas fa-box text-warning"></i> محصولات اخیر</h5>
                    <a href="products.php" class="btn btn-sm btn-outline-primary">مشاهده همه</a>
                </div>
                <div class="card-body">
                    <?php if(count($recent_products) > 0): ?>
                    <div class="list-group">
                        <?php foreach($recent_products as $product): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo $product['name']; ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo $product['category_name'] ?? 'بدون دسته'; ?></small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                                        موجودی: <?php echo $product['stock']; ?>
                                    </span>
                                    <br>
                                    <strong><?php echo number_format($product['price']); ?> تومان</strong>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted text-center">هیچ محصولی ثبت نشده</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- منوها و دسته‌بندی‌های اخیر -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5><i class="fas fa-bars text-info"></i> منوها و دسته‌بندی‌های اخیر</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>منوهای اخیر</h6>
                            <?php if(count($recent_menus) > 0): ?>
                            <ul class="list-unstyled">
                                <?php foreach($recent_menus as $menu): ?>
                                <li class="mb-2">
                                    <i class="fas fa-<?php echo $menu['parent_id'] === null ? 'folder' : 'file'; ?> text-<?php echo $menu['parent_id'] === null ? 'warning' : 'info'; ?>"></i>
                                    <?php echo $menu['name']; ?>
                                    <small class="text-muted d-block"><?php echo $menu['parent_id'] === null ? 'منوی اصلی' : 'زیرمنو'; ?></small>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="menus.php" class="btn btn-sm btn-outline-primary">مدیریت منوها</a>
                            <?php else: ?>
                            <p class="text-muted">هیچ منویی ثبت نشده</p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h6>دسته‌بندی‌های اخیر</h6>
                            <?php if(count($recent_categories) > 0): ?>
                            <ul class="list-unstyled">
                                <?php foreach($recent_categories as $cat): ?>
                                <li class="mb-2">
                                    <i class="fas fa-tag text-success"></i>
                                    <?php echo $cat['name']; ?>
                                    <?php if($cat['description']): ?>
                                    <small class="text-muted d-block"><?php echo $cat['description']; ?></small>
                                    <?php endif; ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="categories.php" class="btn btn-sm btn-outline-primary">مدیریت دسته‌بندی‌ها</a>
                            <?php else: ?>
                            <p class="text-muted">هیچ دسته‌بندی ثبت نشده</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
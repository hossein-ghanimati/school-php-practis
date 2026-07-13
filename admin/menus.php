<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
checkAdminAuth();

$message = '';
$message_type = '';

// افزودن منو
if (isset($_POST['add_menu'])) {
    $name = escape($_POST['name']);
    $link = escape($_POST['link']);
    $parent_id = intval($_POST['parent_id']) ?: 'NULL';
    $order_num = intval($_POST['order_num']);
    
    if (!empty($name)) {
        $query = "INSERT INTO menus (name, link, parent_id, order_num) 
                  VALUES ('$name', '$link', $parent_id, $order_num)";
        if (mysqli_query($conn, $query)) {
            $message = 'منو با موفقیت افزوده شد';
            $message_type = 'success';
        }
    }
}

// حذف منو
if (isset($_GET['delete'])) {
    $menu_id = intval($_GET['delete']);
    $query = "DELETE FROM menus WHERE id = $menu_id";
    if (mysqli_query($conn, $query)) {
        $message = 'منو با موفقیت حذف شد';
        $message_type = 'success';
    }
}

// دریافت لیست منوها
$query = "SELECT * FROM menus ORDER BY parent_id IS NULL DESC, order_num";
$result = mysqli_query($conn, $query);
$menus = mysqli_fetch_all($result, MYSQLI_ASSOC);

// دریافت دسته‌بندی‌ها برای لینک
$categories = getCategories();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-bars"></i> مدیریت منوها</h2>
    
    <?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <div class="row">
        <!-- فرم افزودن منو -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>افزودن منو جدید</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">نام منو</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="link" class="form-label">لینک</label>
                            <select class="form-control" id="link" name="link">
                                <option value="products.php">همه محصولات</option>
                                <?php foreach($categories as $cat): ?>
                                <option value="products.php?category=<?php echo $cat['id']; ?>">
                                    <?php echo $cat['name']; ?>
                                </option>
                                <?php endforeach; ?>
                                <option value="about.php">درباره ما</option>
                                <option value="contact.php">تماس با ما</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">منو والد</label>
                            <select class="form-control" id="parent_id" name="parent_id">
                                <option value="0">بدون والد (منوی اصلی)</option>
                                <?php foreach($menus as $menu): ?>
                                <?php if($menu['parent_id'] === null): ?>
                                <option value="<?php echo $menu['id']; ?>">
                                    <?php echo $menu['name']; ?>
                                </option>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="order_num" class="form-label">ترتیب</label>
                            <input type="number" class="form-control" id="order_num" name="order_num" value="0">
                        </div>
                        <button type="submit" name="add_menu" class="btn btn-success w-100">افزودن</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- لیست منوها -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>منوهای موجود</h5>
                </div>
                <div class="card-body">
                    <?php if(count($menus) > 0): ?>
                    <div class="list-group">
                        <?php foreach($menus as $menu): ?>
                        <div class="list-group-item" style="<?php echo $menu['parent_id'] !== null ? 'margin-right: 30px;' : ''; ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo $menu['name']; ?></strong>
                                    <?php if($menu['parent_id'] !== null): ?>
                                    <span class="badge bg-secondary">زیرمنو</span>
                                    <?php else: ?>
                                    <span class="badge bg-primary">منوی اصلی</span>
                                    <?php endif; ?>
                                    <br>
                                    <small class="text-muted">لینک: <?php echo $menu['link']; ?></small>
                                    <br>
                                    <small class="text-muted">ترتیب: <?php echo $menu['order_num']; ?></small>
                                </div>
                                <div>
                                    <a href="?delete=<?php echo $menu['id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('حذف شود؟')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">هیچ منویی ثبت نشده</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
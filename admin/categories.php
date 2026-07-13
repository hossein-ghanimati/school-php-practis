<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
checkAdminAuth();

$message = '';
$message_type = '';
$show_products = false;
$selected_category = null;

// افزودن دسته‌بندی
if (isset($_POST['add_category'])) {
    $name = escape($_POST['name']);
    $description = escape($_POST['description']);
    
    if (!empty($name)) {
        $query = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
        if (mysqli_query($conn, $query)) {
            $message = 'دسته‌بندی با موفقیت افزوده شد';
            $message_type = 'success';
        }
    }
}

// ویرایش دسته‌بندی
if (isset($_POST['edit_category'])) {
    $category_id = intval($_POST['category_id']);
    $name = escape($_POST['name']);
    $description = escape($_POST['description']);
    
    if (!empty($name) && $category_id > 0) {
        $query = "UPDATE categories SET name = '$name', description = '$description' WHERE id = $category_id";
        if (mysqli_query($conn, $query)) {
            $message = 'دسته‌بندی بروزرسانی شد';
            $message_type = 'success';
        }
    }
}

// حذف دسته‌بندی
if (isset($_GET['delete'])) {
    $category_id = intval($_GET['delete']);
    $query = "DELETE FROM categories WHERE id = $category_id";
    if (mysqli_query($conn, $query)) {
        $message = 'دسته‌بندی با موفقیت حذف شد';
        $message_type = 'success';
    }
}

// نمایش محصولات یک دسته‌بندی
if (isset($_GET['show_products'])) {
    $category_id = intval($_GET['show_products']);
    $query = "SELECT * FROM categories WHERE id = $category_id";
    $result = mysqli_query($conn, $query);
    $selected_category = mysqli_fetch_assoc($result);
    $show_products = true;
}

// دریافت لیست دسته‌بندی‌ها
$query = "SELECT * FROM categories ORDER BY name";
$result = mysqli_query($conn, $query);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);

// دریافت محصولات دسته‌بندی انتخاب شده
$category_products = [];
if ($show_products && $selected_category) {
    $query = "SELECT * FROM products WHERE category_id = {$selected_category['id']} ORDER BY name";
    $result = mysqli_query($conn, $query);
    $category_products = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-tags"></i> مدیریت دسته‌بندی‌ها</h2>
    
    <?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <div class="row">
        <!-- فرم افزودن دسته‌بندی -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>افزودن دسته‌بندی جدید</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">نام</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">توضیحات</label>
                            <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                        </div>
                        <button type="submit" name="add_category" class="btn btn-success w-100">افزودن</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- لیست دسته‌بندی‌ها -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>دسته‌بندی‌های موجود</h5>
                </div>
                <div class="card-body">
                    <?php if(count($categories) > 0): ?>
                    <div class="list-group">
                        <?php foreach($categories as $cat): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo $cat['name']; ?></strong>
                                    <?php if($cat['description']): ?>
                                    <br><small class="text-muted"><?php echo $cat['description']; ?></small>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <a href="?show_products=<?php echo $cat['id']; ?>" 
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> محصولات
                                    </a>
                                    <button class="btn btn-warning btn-sm" 
                                            onclick="editCategory(<?php echo $cat['id']; ?>, '<?php echo $cat['name']; ?>', '<?php echo addslashes($cat['description']); ?>')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?delete=<?php echo $cat['id']; ?>" 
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
                    <p class="text-muted">هیچ دسته‌بندی ثبت نشده</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- نمایش محصولات دسته‌بندی -->
    <?php if($show_products && $selected_category): ?>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>محصولات دسته‌بندی: <?php echo $selected_category['name']; ?></h5>
                    <a href="categories.php" class="btn btn-secondary btn-sm">بستن</a>
                </div>
                <div class="card-body">
                    <?php if(count($category_products) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>نام</th>
                                    <th>قیمت</th>
                                    <th>موجودی</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($category_products as $product): ?>
                                <tr>
                                    <td><?php echo $product['name']; ?></td>
                                    <td><?php echo number_format($product['price']); ?> تومان</td>
                                    <td><?php echo $product['stock']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">هیچ محصولی در این دسته‌بندی وجود ندارد</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- مودال ویرایش -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>ویرایش دسته‌بندی</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="category_id" id="edit_id">
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">نام</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_description" class="form-label">توضیحات</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">لغو</button>
                        <button type="submit" name="edit_category" class="btn btn-primary">ذخیره</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function editCategory(id, name, description) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include '../includes/footer.php'; ?>
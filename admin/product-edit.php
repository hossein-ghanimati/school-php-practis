<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
checkAdminAuth();

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$success = '';
$is_edit = $product_id > 0;

// دریافت اطلاعات محصول برای ویرایش
$product = null;
if ($is_edit) {
    $query = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
    if (!$product) {
        redirect('products.php');
    }
}

// دریافت دسته‌بندی‌ها
$categories = getCategories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = escape($_POST['name']);
    $description = escape($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $stock = intval($_POST['stock']);
    
    if (empty($name) || $price <= 0) {
        $error = 'نام و قیمت الزامی هستند';
    } else {
        if ($is_edit) {
            $query = "UPDATE products SET 
                      name = '$name', 
                      description = '$description', 
                      price = $price, 
                      category_id = " . ($category_id > 0 ? $category_id : 'NULL') . ",
                      stock = $stock 
                      WHERE id = $product_id";
        } else {
            $user_id = $_SESSION['user_id'];
            $query = "INSERT INTO products (name, description, price, category_id, stock, user_id) 
                      VALUES ('$name', '$description', $price, " . ($category_id > 0 ? $category_id : 'NULL') . ", $stock, $user_id)";
        }
        
        if (mysqli_query($conn, $query)) {
            $success = $is_edit ? 'محصول بروزرسانی شد' : 'محصول با موفقیت افزوده شد';
            if (!$is_edit) {
                $product_id = mysqli_insert_id($conn);
                $is_edit = true;
                // دریافت اطلاعات جدید
                $query = "SELECT * FROM products WHERE id = $product_id";
                $result = mysqli_query($conn, $query);
                $product = mysqli_fetch_assoc($result);
            } else {
                $query = "SELECT * FROM products WHERE id = $product_id";
                $result = mysqli_query($conn, $query);
                $product = mysqli_fetch_assoc($result);
            }
        } else {
            $error = 'خطا در ذخیره محصول';
        }
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-<?php echo $is_edit ? 'edit' : 'plus'; ?>"></i> 
        <?php echo $is_edit ? 'ویرایش محصول' : 'افزودن محصول جدید'; ?>
    </h2>
    
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">نام محصول</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo $product['name'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">توضیحات</label>
                            <textarea class="form-control" id="description" name="description" rows="3">
                                <?php echo $product['description'] ?? ''; ?>
                            </textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="price" class="form-label">قیمت (تومان)</label>
                            <input type="number" class="form-control" id="price" name="price" 
                                   value="<?php echo $product['price'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="category_id" class="form-label">دسته‌بندی</label>
                            <select class="form-control" id="category_id" name="category_id">
                                <option value="0">بدون دسته‌بندی</option>
                                <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"
                                    <?php echo isset($product['category_id']) && $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo $cat['name']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="stock" class="form-label">موجودی</label>
                            <input type="number" class="form-control" id="stock" name="stock" 
                                   value="<?php echo $product['stock'] ?? 0; ?>" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <?php echo $is_edit ? 'بروزرسانی' : 'افزودن'; ?>
                        </button>
                        <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">بازگشت</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
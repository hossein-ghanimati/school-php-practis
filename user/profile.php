<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
checkAuth();

$user_id = $_SESSION['user_id'];
$user = getCurrentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = escape($_POST['name']);
    $phone = escape($_POST['phone']);
    $address = escape($_POST['address']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // اعتبارسنجی
    if (empty($name)) {
        $error = 'نام نمی‌تواند خالی باشد';
    } else {
        // بروزرسانی اطلاعات پایه
        $update_query = "UPDATE users SET name = '$name', phone = '$phone', address = '$address' WHERE id = $user_id";
        
        // اگر رمز عبور تغییر داده شده
        if (!empty($new_password)) {
            // بررسی رمز فعلی
            $check_query = "SELECT password FROM users WHERE id = $user_id";
            $check_result = mysqli_query($conn, $check_query);
            $user_data = mysqli_fetch_assoc($check_result);
            
            if (!password_verify($current_password, $user_data['password'])) {
                $error = 'رمز عبور فعلی اشتباه است';
            } elseif ($new_password !== $confirm_password) {
                $error = 'رمز عبور جدید و تکرار آن مطابقت ندارند';
            } elseif (strlen($new_password) < 6) {
                $error = 'رمز عبور جدید باید حداقل ۶ کاراکتر باشد';
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET name = '$name', phone = '$phone', address = '$address', password = '$hashed_password' WHERE id = $user_id";
            }
        }
        
        if (empty($error) && mysqli_query($conn, $update_query)) {
            $success = 'اطلاعات با موفقیت بروزرسانی شد';
            // به‌روزرسانی اطلاعات نمایشی
            $user = getCurrentUser();
        } elseif (empty($error)) {
            $error = 'خطا در بروزرسانی اطلاعات';
        }
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-edit"></i> ویرایش مشخصات</h2>
    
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
                            <label for="name" class="form-label">نام کامل</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo $user['name']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">ایمیل (غیر قابل تغییر)</label>
                            <input type="email" class="form-control" id="email" 
                                   value="<?php echo $user['email']; ?>" disabled>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">تلفن</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="<?php echo $user['phone'] ?? ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">آدرس</label>
                            <textarea class="form-control" id="address" name="address" rows="3"><?php echo $user['address'] ?? ''; ?></textarea>
                        </div>
                        
                        <hr>
                        <h5>تغییر رمز عبور</h5>
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">رمز عبور فعلی</label>
                            <input type="password" class="form-control" id="current_password" name="current_password">
                            <small class="text-muted">برای تغییر رمز عبور، این فیلد را پر کنید</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">رمز عبور جدید</label>
                            <input type="password" class="form-control" id="new_password" name="new_password">
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">تکرار رمز عبور جدید</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">ذخیره تغییرات</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
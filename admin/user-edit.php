<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
checkAdminAuth();

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$success = '';

if ($user_id <= 0) {
    redirect('users.php');
}

// دریافت اطلاعات کاربر
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    redirect('users.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = escape($_POST['name']);
    $email = escape($_POST['email']);
    $role = escape($_POST['role']);
    $password = $_POST['password'];
    
    if (empty($name) || empty($email)) {
        $error = 'نام و ایمیل الزامی هستند';
    } else {
        // بررسی ایمیل تکراری
        $check_query = "SELECT id FROM users WHERE email = '$email' AND id != $user_id";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'این ایمیل قبلاً ثبت شده است';
        } else {
            $update_query = "UPDATE users SET name = '$name', email = '$email', role = '$role'";
            
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $error = 'رمز عبور جدید باید حداقل ۶ کاراکتر باشد';
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $update_query .= ", password = '$hashed_password'";
                }
            }
            
            if (empty($error)) {
                $update_query .= " WHERE id = $user_id";
                
                if (mysqli_query($conn, $update_query)) {
                    $success = 'اطلاعات کاربر بروزرسانی شد';
                    // به‌روزرسانی اطلاعات
                    $query = "SELECT * FROM users WHERE id = $user_id";
                    $result = mysqli_query($conn, $query);
                    $user = mysqli_fetch_assoc($result);
                } else {
                    $error = 'خطا در بروزرسانی';
                }
            }
        }
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2><i class="fas fa-user-edit"></i> ویرایش کاربر</h2>
    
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
                            <label for="email" class="form-label">ایمیل</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo $user['email']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="role" class="form-label">نقش</label>
                            <select class="form-control" id="role" name="role">
                                <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>کاربر</option>
                                <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>مدیر</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">رمز عبور جدید (اختیاری)</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <small class="text-muted">برای تغییر رمز عبور، این فیلد را پر کنید</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> ذخیره تغییرات
                        </button>
                        <a href="users.php" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="fas fa-arrow-right"></i> بازگشت به لیست کاربران
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
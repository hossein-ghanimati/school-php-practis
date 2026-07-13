<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
// حذف session_start() از اینجا

$step = 1;
$error = '';
$success = '';
$email = '';

function generateOTP() {
    return rand(100000, 999999);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_otp'])) {
        $email = escape($_POST['email']);
        $query = "SELECT id FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) > 0) {
            $otp = generateOTP();
            $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));
            $insert_query = "INSERT INTO password_resets (email, token, expires_at) 
                            VALUES ('$email', '$otp', '$expires_at')";
            mysqli_query($conn, $insert_query);
            
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_otp'] = $otp;
            $step = 2;
            $success = 'کد تایید به ایمیل شما ارسال شد (برای تست: ' . $otp . ')';
        } else {
            $error = 'ایمیل یافت نشد';
        }
    } elseif (isset($_POST['verify_otp'])) {
        $otp = $_POST['otp'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($otp != $_SESSION['reset_otp']) {
            $error = 'کد تایید اشتباه است';
        } elseif ($new_password !== $confirm_password) {
            $error = 'رمز عبور و تکرار آن مطابقت ندارند';
        } elseif (strlen($new_password) < 6) {
            $error = 'رمز عبور باید حداقل ۶ کاراکتر باشد';
        } else {
            $email = $_SESSION['reset_email'];
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET password = '$hashed_password' WHERE email = '$email'";
            
            if (mysqli_query($conn, $update_query)) {
                $delete_query = "DELETE FROM password_resets WHERE email = '$email'";
                mysqli_query($conn, $delete_query);
                
                unset($_SESSION['reset_email']);
                unset($_SESSION['reset_otp']);
                
                $success = 'رمز عبور با موفقیت تغییر یافت. می‌توانید وارد شوید.';
                $step = 3;
            } else {
                $error = 'خطا در تغییر رمز عبور';
            }
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-key"></i> فراموشی رمز عبور</h4>
                </div>
                <div class="card-body">
                    <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if($step == 1): ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">ایمیل خود را وارد کنید</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <small class="text-muted">کد تایید به این ایمیل ارسال خواهد شد</small>
                        </div>
                        <button type="submit" name="send_otp" class="btn btn-warning w-100">
                            <i class="fas fa-paper-plane"></i> ارسال کد تایید
                        </button>
                    </form>
                    <div class="mt-3 text-center">
                        <a href="login.php">بازگشت به صفحه ورود</a>
                    </div>
                    <?php elseif($step == 2): ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="otp" class="form-label">کد تایید</label>
                            <input type="text" class="form-control" id="otp" name="otp" 
                                   placeholder="کد ۶ رقمی" maxlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">رمز عبور جدید</label>
                            <input type="password" class="form-control" id="new_password" 
                                   name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">تکرار رمز عبور</label>
                            <input type="password" class="form-control" id="confirm_password" 
                                   name="confirm_password" required>
                        </div>
                        <button type="submit" name="verify_otp" class="btn btn-success w-100">
                            <i class="fas fa-check"></i> تایید و تغییر رمز
                        </button>
                    </form>
                    <?php elseif($step == 3): ?>
                    <div class="text-center">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        <h4 class="mt-3">رمز عبور با موفقیت تغییر یافت</h4>
                        <a href="login.php" class="btn btn-primary mt-3">ورود به حساب کاربری</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
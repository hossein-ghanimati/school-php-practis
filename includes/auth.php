<?php
// شروع سشن فقط اگر قبلاً شروع نشده باشه
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function loginUser($user_id, $role) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_role'] = $role;
}

function logoutUser() {
    session_destroy();
}

function checkAuth() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect('login.php');
    }
}

function checkAdmin() {
    checkAuth();
    if (!isAdmin()) {
        redirect('user/dashboard.php');
    }
}
?>
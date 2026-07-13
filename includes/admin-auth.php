<?php
require_once 'auth.php';

function checkAdminAuth() {
    checkAuth();
    if (!isAdmin()) {
        redirect('user/dashboard.php');
    }
}
?>
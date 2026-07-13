<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php'; // اضافه کردن این خط

logoutUser();
redirect('index.php');
?>
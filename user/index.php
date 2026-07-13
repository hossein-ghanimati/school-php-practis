<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

checkAuth();
redirect('dashboard.php');
?>
<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'shop_db';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("اتصال به دیتابیس失敗: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
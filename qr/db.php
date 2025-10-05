<?php
$host = 'localhost';
$user = 'root'; // tài khoản mặc định của XAMPP
$pass = '';     // mặc định root trong XAMPP không có mật khẩu
$db   = 'datawebsite'; // tên cơ sở dữ liệu mới

$conn = new mysqli($host, $user, $pass, $db);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

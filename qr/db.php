<?php
$host = 'localhost';
$user = 'root';       // đổi sang root
$pass = '';           // mật khẩu root (nếu có thì điền vào, thường XAMPP mặc định rỗng)
$db   = 'datawebsite'; // tên database bạn muốn kết nối

$conn = new mysqli($host, $user, $pass, $db);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

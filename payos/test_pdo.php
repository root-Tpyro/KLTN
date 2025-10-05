<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=test;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Kết nối database thành công!";
} catch (PDOException $e) {
    echo "❌ Kết nối database thất bại: " . $e->getMessage();
}

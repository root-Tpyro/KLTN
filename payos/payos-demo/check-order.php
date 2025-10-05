<?php
require_once __DIR__ . '/vendor/autoload.php';

use PayOS\PayOS;

// Khởi tạo PayOS
$payOS = new PayOS('c8e5a933-24cd-44ae-98b9-9455bc5c83e4', '27ef0e85-abaa-4588-acac-1238c73cd241', '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566');

// Đây là orderCode bạn muốn kiểm tra
$orderCode = 123456; // đổi thành mã đơn hàng thật

try {
    $response = $payOS->getPaymentLinkInfomation($orderCode);
    echo "<h2>Thông tin đơn hàng:</h2>";
    echo "<pre>";
    print_r($response);
    echo "</pre>";
} catch (\Throwable $th) {
    echo 'Lỗi khi kiểm tra đơn hàng: ' . $th->getMessage();
}

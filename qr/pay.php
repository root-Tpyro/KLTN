<?php
require_once __DIR__ . '/vendor/autoload.php';   // vì pay.php cùng cấp với vendor

use PayOS\PayOS;

$payos = new PayOS(
    'c8e5a933-24cd-44ae-98b9-9455bc5c83e4',     // Điền Client ID của bạn ở đây
    '27ef0e85-abaa-4588-acac-1238c73cd241',       // Điền API Key
    '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566'   // Điền Checksum Key
);

// Tạo đơn hàng mẫu
$body = [
    'orderCode' => time(),
    'amount' => 50000,
    'description' => 'Thanh toán đơn #123', // chỉ 21 ký tự

    'returnUrl' => 'http://localhost/payos-demo/return.php',
    'cancelUrl' => 'http://localhost/KLTN/index.php?controller=order'
];

try {
    $response = $payos->createPaymentLink($body);
    header('Location: ' . $response['checkoutUrl']);
} catch (Exception $e) {
    echo 'Lỗi tạo link thanh toán: ' . $e->getMessage();
}

<?php
require_once __DIR__ . '/vendor/autoload.php'; // Gọi thư viện

use PayOS\PayOS;

// Thay thông tin thật ở đây
$CLIENT_ID = 'c8e5a933-24cd-44ae-98b9-9455bc5c83e4';
$API_KEY =  '27ef0e85-abaa-4588-acac-1238c73cd241';
$CHECKSUM_KEY = '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566';

$payOS = new PayOS($CLIENT_ID, $API_KEY, $CHECKSUM_KEY);

// Dữ liệu đơn hàng
$data = [
    "orderCode" => intval(substr(strval(microtime(true) * 10000), -6)), // random mã đơn
    "amount" => 2000, // đơn vị VND
    "description" => "Thanh toán đơn hàng demo",
    "returnUrl" => "http://localhost/sucess.html",
    "cancelUrl" => "http://localhost/cancel.html"
];

try {
    $response = $payOS->createPaymentLink($data);
    header("Location: " . $response['checkoutUrl']);
    exit;
} catch (\Throwable $th) {
    echo "Lỗi: " . $th->getMessage();
}

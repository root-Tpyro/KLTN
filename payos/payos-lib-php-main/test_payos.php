<?php
require __DIR__ . '/vendor/autoload.php';

use PayOS\PayOS;

// Khởi tạo PayOS
$clientId = "c8e5a933-24cd-44ae-98b9-9455bc5c83e4";
$apiKey = "27ef0e85-abaa-4588-acac-1238c73cd241";
$checksumKey = "65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566";

$payOS = new PayOS($clientId, $apiKey, $checksumKey);

// Tạo đơn thanh toán
$orderCode = intval(substr(strval(microtime(true) * 10000), -6));
$paymentData = [
    'orderCode' => $orderCode,
    'amount' => 2000,
    'description' => 'Thanh toán đơn hàng',
    'items' => [
        [
            "price" => 2000,
            "name" => "Mỳ tôm",
            'quantity' => 1
        ],
    ],
    'cancelUrl' => "https://example.com/cancel",
    'returnUrl' => "https://example.com/return",
];

// Gọi API tạo payment link
try {
    $createResult = $payOS->createPaymentLink($paymentData);

    echo "<pre>";
    print_r($createResult);
    echo "</pre>";
} catch (Exception $e) {
    echo "Có lỗi xảy ra: " . $e->getMessage();
}

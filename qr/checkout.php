<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/db_connect.php';
session_start();

use PayOS\PayOS;

$CLIENT_ID = 'c8e5a933-24cd-44ae-98b9-9455bc5c83e4';
$API_KEY = '27ef0e85-abaa-4588-acac-1238c73cd241';
$CHECKSUM_KEY = '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566';
$payOS = new PayOS($CLIENT_ID, $API_KEY, $CHECKSUM_KEY);

// ✅ Kiểm tra giỏ hàng
if (empty($_SESSION['cart'])) {
    die("❌ Giỏ hàng trống!");
}

// ✅ Chuẩn bị dữ liệu
$stmt = $pdo->query("SHOW TABLE STATUS LIKE 'orders'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$next_id = $row['Auto_increment'];

$totalAmount = 0;
$items = [];
foreach ($_SESSION["cart"] as $item) {
    $quantity = (int)$item["number"];
    $price = (int)$item["price"];
    $name = $item["name"] ?? "Sản phẩm";
    $totalAmount += $price * $quantity;
    $items[] = [
        "name"     => $name,
        "quantity" => $quantity,
        "price"    => $price,
        "unit"     => "cái"
    ];
}

$orderCode = (int)($next_id . rand(10, 99));

// ✅ Lưu dữ liệu tạm để webhook đọc lại
$tmpDir = __DIR__ . "/../qr/tmp";

if (!is_dir($tmpDir)) {
    mkdir($tmpDir, 0777, true);
}

$cartData = [
    "customer_id" => $_SESSION['customer_id'] ?? null,
    "cart"        => $_SESSION['cart'],
    "total"       => $totalAmount
];
file_put_contents("$tmpDir/cart_$orderCode.json", json_encode($cartData));

// ✅ Gửi dữ liệu sang PayOS
$data = [
    "orderCode"   => $orderCode,
    "amount"      => (int)$totalAmount,
    "description" => "Thanh toán đơn hàng",
    "returnUrl"   => "https://lyda-rudish-gabriele.ngrok-free.dev/KLTN/index.php?controller=order&action=success",
    "cancelUrl"   => "http://localhost/KLTN/index.php?controller=order",
    "items"       => $items,
];

try {
    $response = $payOS->createPaymentLink($data);
    header("Location: " . $response['checkoutUrl']);
    exit;
} catch (Exception $e) {
    echo "❌ Lỗi PayOS: " . $e->getMessage();
}

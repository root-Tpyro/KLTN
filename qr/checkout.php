<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/db_connect.php';
session_start();

use PayOS\PayOS;

// Khởi tạo PayOS SDK
$CLIENT_ID = 'c8e5a933-24cd-44ae-98b9-9455bc5c83e4';
$API_KEY = '27ef0e85-abaa-4588-acac-1238c73cd241';
$CHECKSUM_KEY = '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566';

$payOS = new PayOS($CLIENT_ID, $API_KEY, $CHECKSUM_KEY);

// ✅ Kiểm tra giỏ hàng
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    die("❌ Giỏ hàng trống, không thể thanh toán!");
}

// ✅ Lấy ID kế tiếp của bảng orders (chưa insert)
$stmt = $pdo->query("SHOW TABLE STATUS LIKE 'orders'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$next_id = $row['Auto_increment']; // 💯 chính là order_id sắp tới

// ✅ Tính tổng tiền & danh sách sản phẩm
$totalAmount = 0;
$items = [];

foreach ($_SESSION["cart"] as $item) {
    $quantity = (int)$item["number"];
    $price = (int)$item["price"];
    $name = isset($item["name"]) ? (string)$item["name"] : "Sản phẩm";

    $totalAmount += $price * $quantity;

    $items[] = [
        "name"     => $name,
        "quantity" => $quantity,
        "price"    => $price,
        "unit"     => "cái"
    ];
}

// ✅ Lưu thông tin đơn tạm vào session (để callback dùng)
$_SESSION['pending_order'] = [
    'next_id'     => $next_id,
    'customer_id' => $_SESSION['customer_id'] ?? null,
    'cart'        => $_SESSION['cart'],
    'total'       => $totalAmount
];
$orderCode = (int)($next_id . rand(10, 99)); // tạo mã thanh toán duy nhất
// ✅ Dữ liệu gửi PayOS
$data = [
    "orderCode"   => $orderCode, // chính là ID thật trong bảng orders
    "amount"      => (int)$totalAmount,
    "description" => "Thanh toán đơn hàng #" . $next_id,
    "returnUrl"   => "http://localhost/KLTN/index.php?controller=order&action=success",
    "cancelUrl"   => "http://localhost/KLTN/index.php?controller=order",
    "items"       => $items
];

try {
    $response = $payOS->createPaymentLink($data);

    // ✅ Chuyển hướng tới trang thanh toán PayOS
    header("Location: " . $response['checkoutUrl']);
    exit;
} catch (Exception $e) {
    echo "❌ Lỗi tạo liên kết PayOS: " . $e->getMessage();
}

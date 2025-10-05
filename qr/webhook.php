<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/db_connect.php';

use PayOS\PayOS;

$CLIENT_ID = 'c8e5a933-24cd-44ae-98b9-9455bc5c83e4';
$API_KEY = '27ef0e85-abaa-4588-acac-1238c73cd241';
$CHECKSUM_KEY = '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566';

$payOS = new PayOS($CLIENT_ID, $API_KEY, $CHECKSUM_KEY);

// ✅ Đọc raw payload do PayOS gửi
$payload = file_get_contents('php://input');
$data = json_decode($payload, true);

if (!$data) {
    http_response_code(400);
    echo "Invalid JSON";
    exit;
}

$orderCode = $data['data']['orderCode'] ?? null;
$status = $data['data']['status'] ?? null;

if ($status === 'PAID') {
    // ✅ Lấy lại thông tin từ description (chính là dữ liệu ta gửi bên kia)
    $meta = json_decode($data['data']['description'], true);

    $customer_id = $meta['customer_id'] ?? null;
    $cart = $meta['cart'] ?? [];
    $total = 0;

    foreach ($cart as $p) {
        $total += $p['price'] * $p['number'];
    }

    // ✅ Insert đơn hàng thật
    $conn = Connection::getInstance();
    $query = $conn->prepare("
        INSERT INTO orders (customer_id, total_price, create_at, status, payment_method, payment_status, order_code)
        VALUES (:customer_id, :total_price, NOW(), 'completed', 'payos', 'paid', :order_code)
    ");
    $query->execute([
        ":customer_id" => $customer_id,
        ":total_price" => $total,
        ":order_code" => $orderCode
    ]);

    $order_id = $conn->lastInsertId();

    // ✅ Insert chi tiết đơn hàng
    foreach ($cart as $p) {
        $stmt = $conn->prepare("INSERT INTO orderdetails (order_id, product_id, number, price)
                                VALUES (:order_id, :product_id, :number, :price)");
        $stmt->execute([
            ":order_id" => $order_id,
            ":product_id" => $p['id'],
            ":number" => $p['number'],
            ":price" => $p['price']
        ]);
    }

    http_response_code(200);
    echo "✅ Order created for code {$orderCode}";
} else {
    http_response_code(200);
    echo "Ignored status: " . $status;
}

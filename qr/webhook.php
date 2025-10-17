<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/db_connect.php'; // Có biến $pdo là PDO

use PayOS\PayOS;

// === Cấu hình PayOS ===
$CLIENT_ID = 'c8e5a933-24cd-44ae-98b9-9455bc5c83e4';
$API_KEY = '27ef0e85-abaa-4588-acac-1238c73cd241';
$CHECKSUM_KEY = '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566';
$payOS = new PayOS($CLIENT_ID, $API_KEY, $CHECKSUM_KEY);

// === Cấu hình header ===
header('Content-Type: application/json; charset=utf-8');

// === Bước 1: Nhận và kiểm tra payload ===
$payload = file_get_contents('php://input');
$data = json_decode($payload, true);

if (empty($data)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

// === Bước 2: Trích xuất thông tin cần thiết ===
$body = $data['data'] ?? $data;
$orderCode = $body['orderCode'] ?? null;
$status = strtoupper($body['status'] ?? '');
$code = $body['code'] ?? null;
$desc = strtolower($body['desc'] ?? '');

// === Bước 3: Chỉ xử lý khi thanh toán thành công ===
if (in_array($status, ['PAID']) || $code === '00' || $desc === 'success') {
    $tmpFile = __DIR__ . "/tmp/cart_{$orderCode}.json";

    if (!file_exists($tmpFile)) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Cart data not found for orderCode {$orderCode}"]);
        exit;
    }

    $meta = json_decode(file_get_contents($tmpFile), true);
    unlink($tmpFile); // ✅ Xoá file sau khi xử lý

    $customer_id = $meta['customer_id'] ?? null;
    $cart = $meta['cart'] ?? [];
    $total = $meta['total'] ?? 0;

    if (!$customer_id || empty($cart)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Missing customer or cart data"]);
        exit;
    }

    try {
        // === Bắt đầu transaction ===
        $pdo->beginTransaction();

        // === Xử lý coupon nếu có ===
        $couponCode = $meta['coupon'] ?? null;
        $coupon_id = null;

        if (!empty($couponCode)) {
            $stmtCoupon = $pdo->prepare("SELECT id FROM coupons WHERE code = :code LIMIT 1");
            $stmtCoupon->execute([':code' => $couponCode]);
            if ($row = $stmtCoupon->fetch(PDO::FETCH_ASSOC)) {
                $coupon_id = $row['id'];
            }
        }

        // === Thêm đơn hàng ===
        $query = $pdo->prepare("
            INSERT INTO orders (customer_id, total_price, create_at, status, payment_method, payment_status, coupon_id)
            VALUES (:customer_id, :total_price, NOW(), 'pending', 'QR', 'paid', :coupon_id)
        ");
        $query->execute([
            ":customer_id" => $customer_id,
            ":total_price" => $total,
            ":coupon_id"   => $coupon_id
        ]);

        $order_id = $pdo->lastInsertId();

        // === Ghi chi tiết đơn hàng ===
        $stmt = $pdo->prepare("
            INSERT INTO orderdetails (order_id, product_id, number, price)
            VALUES (:order_id, :product_id, :number, :price)
        ");
        foreach ($cart as $p) {
            $stmt->execute([
                ":order_id"   => $order_id,
                ":product_id" => $p['id'],
                ":number"     => $p['number'],
                ":price"      => $p['price']
            ]);
        }

        // === Commit transaction ===
        $pdo->commit();

        http_response_code(200);
        echo json_encode(["success" => true, "message" => "✅ Order created successfully", "order_id" => $order_id]);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
    }
    exit;
}

// === Bước 4: Trạng thái khác => bỏ qua ===
http_response_code(200);
echo json_encode(["success" => true, "message" => "Ignored status"]);

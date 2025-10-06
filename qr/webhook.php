<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/db_connect.php'; // Dùng $pdo thay vì Connection

use PayOS\PayOS;

// === Cấu hình PayOS ===
$CLIENT_ID = 'c8e5a933-24cd-44ae-98b9-9455bc5c83e4';
$API_KEY = '27ef0e85-abaa-4588-acac-1238c73cd241';
$CHECKSUM_KEY = '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566';
$payOS = new PayOS($CLIENT_ID, $API_KEY, $CHECKSUM_KEY);

// === Cấu hình Log ===
$logFile = __DIR__ . '/webhook.log';
function writeLog($msg)
{
    global $logFile;
    file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] " . $msg . PHP_EOL, FILE_APPEND);
}

header('Content-Type: application/json; charset=utf-8');

// === Bước 1: Nhận payload JSON và ghi log ===
$payload = file_get_contents('php://input');
writeLog("📩 [Webhook Received] Payload: " . $payload);

$data = json_decode($payload, true);
if (empty($data)) {
    writeLog("❌ [Error] Empty or invalid JSON payload");
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Empty or invalid JSON"]);
    exit;
}

// === Chuẩn hoá dữ liệu nhận vào ===
$body = $data['data'] ?? $data;
$orderCode = $body['orderCode'] ?? null;
$code  = $body['code'] ?? ($body['data']['code'] ?? null);
$desc  = strtolower($body['desc'] ?? ($body['data']['desc'] ?? ''));
$status = $body['status'] ?? ($body['data']['status'] ?? null);

// === Bước 2: Xử lý thanh toán thành công ===
if (in_array($status, ['PAID', 'paid']) || $code === '00' || $desc === 'success') {

    writeLog("✅ [Payment Success] OrderCode={$orderCode}, Status={$status}, Code={$code}");

    $tmpFile = __DIR__ . "/tmp/cart_{$orderCode}.json";
    if (!file_exists($tmpFile)) {
        writeLog("⚠️ [Cart Missing] {$tmpFile} không tồn tại!");
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Cart data not found for orderCode {$orderCode}"]);
        exit;
    }

    $meta = json_decode(file_get_contents($tmpFile), true);
    unlink($tmpFile); // Xóa file tạm sau khi dùng

    $customer_id = $meta['customer_id'] ?? null;
    $cart = $meta['cart'] ?? [];
    $total = $meta['total'] ?? 0;

    try {
        global $pdo;

        // === Ghi vào bảng orders ===
        // === Ghi vào bảng orders ===
        $query = $pdo->prepare("
    INSERT INTO orders (customer_id, total_price, create_at, status, payment_method, payment_status)
    VALUES (:customer_id, :total_price, NOW(), 'pending', 'QR', 'paid')
");
        $ok = $query->execute([
            ":customer_id" => $customer_id,
            ":total_price" => $total
        ]);


        if (!$ok) {
            writeLog("❌ [DB Error] Không thể insert vào bảng orders cho OrderCode={$orderCode}");
            throw new Exception("Insert orders failed");
        }

        $order_id = $pdo->lastInsertId();
        writeLog("📝 [Order Saved] ID={$order_id}, Total={$total}");

        // === Ghi chi tiết sản phẩm ===
        $stmt = $pdo->prepare("
            INSERT INTO orderdetails (order_id, product_id, number, price)
            VALUES (:order_id, :product_id, :number, :price)
        ");
        foreach ($cart as $p) {
            $stmt->execute([
                ":order_id" => $order_id,
                ":product_id" => $p['id'],
                ":number" => $p['number'],
                ":price" => $p['price']
            ]);
            writeLog("   ➕ [OrderDetail Added] ProductID={$p['id']}, Qty={$p['number']}, Price={$p['price']}");
        }

        writeLog("🎉 [SUCCESS] Đơn hàng (OrderID={$order_id}) đã được lưu thành công!");
        http_response_code(200);
        echo json_encode(["success" => true, "message" => "✅ Order created successfully (OrderID={$order_id})"]);
    } catch (Exception $e) {
        writeLog("💥 [Exception] " . $e->getMessage());
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
    }
    exit;
}

// === Bước 3: Nếu không phải thanh toán thành công ===
writeLog("ℹ️ [Ignored] Status={$status}, Code={$code}, Desc={$desc}, OrderCode={$orderCode}");
http_response_code(200);
echo json_encode(["success" => true, "message" => "Ignored status"]);

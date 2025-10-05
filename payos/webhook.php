<?php
require_once __DIR__ . '/vendor/autoload.php';

// Kết nối database
$pdo = new PDO('mysql:host=localhost;dbname=test;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Kiểm tra xem có phải là GET (nếu PayOS kiểm tra webhook URL)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    http_response_code(200);
    echo "Webhook endpoint ready!";
    exit;
}

// Nhận dữ liệu POST
$body = file_get_contents('php://input');

// Log dữ liệu để debug (nếu cần)
file_put_contents('log.txt', $body . PHP_EOL, FILE_APPEND);

if (empty($body)) {
    http_response_code(200);
    echo json_encode(["message" => "No content to process"]);
    exit;
}

// Giải mã JSON
$webhook = json_decode($body, true);

// Kiểm tra nếu có lỗi khi giải mã
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(200);
    echo json_encode(["message" => "Invalid JSON payload"]);
    exit;
}

// Lưu dữ liệu vào database
$data = $webhook['data'] ?? null;
if ($data) {
    try {
        $stmt = $pdo->prepare("INSERT INTO payments 
            (order_code, amount, account_number, reference,currency, transaction_datetime, description) 
            VALUES 
            (:order_code, :amount, :account_number, :reference, :currency, :transaction_datetime, :description)");

        $stmt->execute([
            ':order_code' => $data['orderCode'],
            ':amount' => $data['amount'],
            ':account_number' => $data['accountNumber'],
            ':reference' => $data['reference'],
            ':currency' => $data['currency'],
            ':transaction_datetime' => $data['transactionDateTime'],
            ':description' => $data['description'],

        ]);

        // Trả về thông báo thành công
        http_response_code(200);
        echo json_encode(["message" => "Webhook processed successfully"]);
    } catch (PDOException $e) {
        // Nếu có lỗi khi insert vào database
        http_response_code(500);
        echo json_encode([
            "message" => "Database error",
            "error" => $e->getMessage()
        ]);
    }
} else {
    http_response_code(200);
    echo json_encode(["message" => "No data to process"]);
}

<?php
require_once __DIR__ . '/vendor/autoload.php'; // Gọi thư viện SDK PayOS

use PayOS\PayOS;

// Thông tin thật
$CLIENT_ID = 'c8e5a933-24cd-44ae-98b9-9455bc5c83e4';
$API_KEY =  '27ef0e85-abaa-4588-acac-1238c73cd241';
$CHECKSUM_KEY = '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566';

$payOS = new PayOS($CLIENT_ID, $API_KEY, $CHECKSUM_KEY);

// Dữ liệu đơn hàng
$data = [
    "orderCode" => intval(substr(strval(microtime(true) * 10000), -6)),
    "amount" => 2000,
    "description" => "Thanh toán đơn hàng demo",
    "returnUrl" => "http://localhost/payos-demo/success.php",
    "cancelUrl" => "http://localhost/payos-demo/cancel.php",
];

try {
    $response = $payOS->createPaymentLink($data);

    // Kiểm tra nếu có trả về giá trị từ response
    $qrCodeData = $response['qrCode'] ?? '';
    $bankName = $response['accountName'] ?? 'N/A';
    $accountNumber = $response['accountNumber'] ?? 'N/A';
    $amount = $response['amount'] ?? 0;
    $description = $response['description'] ?? 'N/A';

    // Tạo link ảnh QR code
    $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qrCodeData);
} catch (\Throwable $th) {
    die("Lỗi: " . $th->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thanh Toán Đơn Hàng</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .checkout-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 400px;
            animation: fadeIn 1s ease;
        }

        .checkout-box h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .checkout-box img {
            width: 300px;
            height: 300px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 5px;
            background: #f9f9f9;
        }

        .info {
            text-align: left;
            margin-top: 20px;
            font-size: 16px;
        }

        .info div {
            margin-bottom: 12px;
        }

        .copy-button,
        .cancel-button {
            background: #007bff;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            margin-left: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .copy-button:hover {
            background: #0056b3;
        }

        .cancel-button {
            background: #dc3545;
            margin-top: 20px;
            width: 100%;
        }

        .cancel-button:hover {
            background: #b02a37;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="checkout-box">
        <h2>Quét Mã Để Thanh Toán</h2>
        <img src="<?= $qrImageUrl ?>" alt="QR Code" id="qrImage">
        <div class="info">
            <div><strong>Chủ tài khoản:</strong> <?= htmlspecialchars($bankName) ?></div>
            <div><strong>Số tài khoản:</strong> <?= htmlspecialchars($accountNumber) ?>
                <button class="copy-button" onclick="copyText('<?= $accountNumber ?>')">Sao chép</button>
            </div>
            <div><strong>Số tiền:</strong> <?= number_format($amount, 0, ',', '.') ?> VND
                <button class="copy-button" onclick="copyText('<?= $amount ?>')">Sao chép</button>
            </div>
            <div><strong>Nội dung chuyển khoản:</strong> <?= htmlspecialchars($description) ?>
                <button class="copy-button" onclick="copyText('<?= $description ?>')">Sao chép</button>
            </div>
            <button class="cancel-button" onclick="window.location.href='<?= $data['cancelUrl'] ?>'">Hủy Giao Dịch</button>
        </div>
    </div>

    <script>
        function copyText(text) {
            navigator.clipboard.writeText(text);
            alert("Đã sao chép: " + text);
        }
    </script>

</body>

</html>
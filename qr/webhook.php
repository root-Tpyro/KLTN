<?php
require_once __DIR__ . '/../vendors/autoload.php';
require_once __DIR__ . '/db_connect.php'; // Có biến $pdo là PDO

use PayOS\PayOS;

// === Cấu hình PayOS ===
$CLIENT_ID = 'c8e5a933-24cd-44ae-98b9-9455bc5c83e4';
$API_KEY = '27ef0e85-abaa-4588-acac-1238c73cd241';
$CHECKSUM_KEY = '65505ebf42b5365da6e5597bb03d76a3c4aa79c170edea6ded21f80f71ef4566';
$payOS = new PayOS($CLIENT_ID, $API_KEY, $CHECKSUM_KEY);

// === Hàm ghi log ===

// === Header ===
header('Content-Type: application/json; charset=utf-8');

// === Test endpoint qua GET ===
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  http_response_code(200);
  echo json_encode(["message" => "✅ Webhook endpoint is ready!"]);
  exit;
}

try {
  // === Nhận payload thô ===
  $payload = file_get_contents('php://input');


  if (empty($payload)) {
    throw new Exception("No content received");
  }

  // === Giải mã JSON ===
  $data = json_decode($payload, true);
  if (json_last_error() !== JSON_ERROR_NONE) {
    throw new Exception("Invalid JSON");
  }

  // === Lấy thông tin chính ===
  $body = $data['data'] ?? $data;
  $orderCode = $body['orderCode'] ?? null;
  $status = strtoupper($body['status'] ?? '');
  $code = $body['code'] ?? '';
  $desc = strtolower($body['desc'] ?? '');



  // === Xử lý khi thanh toán thành công ===
  if (in_array($status, ['PAID']) || $code === '00' || $desc === 'success') {
    $tmpFile = __DIR__ . "/tmp/cart_{$orderCode}.json";


    if (!file_exists($tmpFile)) {
      throw new Exception("Cart data not found for orderCode {$orderCode}");
    }

    $meta = json_decode(file_get_contents($tmpFile), true);
    unlink($tmpFile); // ✅ Xoá file sau khi xử lý

    $customer_id = $meta['customer_id'] ?? null;
    $cart = $meta['cart'] ?? [];
    $total = $meta['total'] ?? 0;

    if (!$customer_id || empty($cart)) {
      throw new Exception("Missing customer or cart data");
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
      $stmtOrder = $pdo->prepare("
                INSERT INTO orders (customer_id, total_price, create_at, status, payment_method, payment_status, coupon_id)
                VALUES (:customer_id, :total_price, NOW(), 'pending', 'QR', 'paid', :coupon_id)
            ");
      $stmtOrder->execute([
        ":customer_id" => $customer_id,
        ":total_price" => $total,
        ":coupon_id"   => $coupon_id
      ]);

      $order_id = $pdo->lastInsertId();


      // === Ghi chi tiết đơn hàng ===
      $stmtDetail = $pdo->prepare("
                INSERT INTO orderdetails (order_id, product_id, number, price)
                VALUES (:order_id, :product_id, :number, :price)
            ");
      foreach ($cart as $p) {
        $stmtDetail->execute([
          ":order_id"   => $order_id,
          ":product_id" => $p['id'],
          ":number"     => $p['number'],
          ":price"      => $p['price']
        ]);
      }



      // ✅ Lấy thông tin khách hàng
      $query = $pdo->prepare("SELECT name, email FROM customers WHERE id = :id LIMIT 1");
      $query->execute([":id" => $customer_id]);
      $customer = $query->fetch(PDO::FETCH_OBJ);

      // ✅ Biến cơ bản
      $payment_method = 'QR';
      $discount_percent = 0;
      $total_price = array_sum(array_map(fn($i) => $i['price'] * $i['number'], $cart));

      // ✅ Kiểm tra mã giảm giá (nếu có)
      if (!empty($couponCode)) {
        $stmtCoupon = $pdo->prepare("SELECT id, discount_percent FROM coupons WHERE code = :code LIMIT 1");
        $stmtCoupon->execute([':code' => $couponCode]);
        if ($row = $stmtCoupon->fetch(PDO::FETCH_ASSOC)) {
          $coupon_id = $row['id'];
          $discount_percent = $row['discount_percent'] ?? 0;
        }
      }

      // ✅ Tính toán tổng giảm giá và tổng thanh toán
      $discount_amount = ($discount_percent > 0) ? ($total_price * $discount_percent / 100) : 0;
      $shipping_fee = 0;
      $total_with_shipping = $total_price - $discount_amount + $shipping_fee;

      // ✅ Cấu hình PHPMailer
      require_once __DIR__ . '/../PHPMailer-master/src/PHPMailer.php';
      require_once __DIR__ . '/../PHPMailer-master/src/SMTP.php';
      require_once __DIR__ . '/../PHPMailer-master/src/Exception.php';

      $mail = new PHPMailer\PHPMailer\PHPMailer();
      $mail->isSMTP();
      $mail->SMTPAuth = true;
      $mail->SMTPSecure = 'ssl';
      $mail->Host = 'smtp.gmail.com';
      $mail->Port = 465;
      $mail->isHTML(true);
      $mail->Username = 'ngiangdo76@gmail.com';
      $mail->Password = 'ssxjzgrvaehumuyj'; // App Password
      $mail->setFrom('ngiangdo76@gmail.com', 'AB Beauty World');
      $mail->addAddress($customer->email);
      $mail->CharSet = 'UTF-8';
      $mail->Subject = "Xác nhận đơn hàng #$order_id tại AB Beauty World";

      // ✅ Tạo nội dung email
      $body = "
<div style='font-family:Arial,Helvetica,sans-serif;background:#f4f4f4;padding:30px;'>
  <div style='max-width:750px;margin:auto;background:white;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);'>
    
    <!-- HEADER -->
    <div style='background:linear-gradient(90deg, #c2185b, #e91e63);color:white;padding:30px 20px;text-align:center;'>
      <h1 style='margin:0;font-size:28px;font-weight:bold;letter-spacing:0.5px;'>🧾 HÓA ĐƠN ĐẶT HÀNG</h1>
      <p style='margin:5px 0 0;font-size:14px;color:#ffe4ec;'>Cảm ơn bạn đã mua sắm tại <b>AB Beauty World</b></p>
    </div>

    <!-- ORDER INFO -->
    <div style='padding:25px 30px;border-bottom:2px solid #f1f1f1;'>
      <table style='width:100%;font-size:15px;color:#333;'>
        <tr>
          <td><b>Mã đơn hàng:</b> #$order_id</td>
        </tr>
        <tr>
          <td style='padding-top:8px;'><b>Ngày đặt:</b> <span style='color:#c2185b;'>" . date('d/m/Y H:i') . "</span></td>
        </tr>
        <tr>
          <td style='padding-top:8px;'><b>Khách hàng:</b> " . htmlspecialchars($customer->name) . "</td>
        </tr>
      </table>
    </div>

    <!-- ORDER ITEMS -->
    <div style='padding:25px 30px;'>
      <h3 style='color:#c2185b;margin-bottom:15px;'>Chi tiết đơn hàng</h3>
      <table style='width:100%;border-collapse:collapse;font-size:14px;'>
        <thead>
          <tr style='background:#f9f9f9;text-align:center;border:1px solid #ddd;'>
            <th style='padding:10px;border:1px solid #ddd;'>Sản phẩm</th>
            <th style='padding:10px;border:1px solid #ddd;'>Số lượng</th>
            <th style='padding:10px;border:1px solid #ddd;'>Đơn giá</th>
            <th style='padding:10px;border:1px solid #ddd;'>Thành tiền</th>
          </tr>
        </thead>
        <tbody>";

      foreach ($cart as $item) {
        $subtotal = $item['price'] * $item['number'];
        $body .= "
      <tr style='text-align:center;'>
        <td style='padding:10px;border:1px solid #ddd;text-align:left;'>" . htmlspecialchars($item['name']) . "</td>
        <td style='padding:10px;border:1px solid #ddd;'>{$item['number']}</td>
        <td style='padding:10px;border:1px solid #ddd;'>" . number_format($item['price']) . "đ</td>
        <td style='padding:10px;border:1px solid #ddd;'>" . number_format($subtotal) . "đ</td>
      </tr>";
      }

      $body .= "
        </tbody>
      </table>
    </div>

    <!-- SUMMARY -->
    <div style='padding:25px 30px;background:#fafafa;border-top:2px solid #f1f1f1;'>
      <h3 style='color:#c2185b;margin-bottom:15px;'>Tổng kết đơn hàng</h3>
      <table style='width:100%;font-size:15px;line-height:1.6;'>
        <tr>
          <td style='color:#555;'>Tạm tính:</td>
          <td style='text-align:right;'>" . number_format($total_price) . "đ</td>
        </tr>";

      if ($discount_percent > 0) {
        $body .= "
        <tr>
          <td style='color:#555;'>Giảm giá ({$discount_percent}%):</td>
          <td style='text-align:right;'>- " . number_format($discount_amount) . "đ</td>
        </tr>";
      } else {
        $body .= "
        <tr>
          <td style='color:#555;'>Mã giảm giá:</td>
          <td style='text-align:right;'>0đ</td>
        </tr>";
      }

      $body .= "
        <tr>
          <td style='color:#555;'>Phí vận chuyển:</td>
          <td style='text-align:right;'>" . number_format($shipping_fee) . "đ</td>
        </tr>
        <tr>
          <td style='color:#333;font-weight:bold;font-size:16px;border-top:1px solid #ddd;padding-top:10px;'>Tổng thanh toán:</td>
          <td style='text-align:right;font-weight:bold;font-size:16px;color:#c2185b;border-top:1px solid #ddd;padding-top:10px;'>" . number_format($total_with_shipping) . "đ</td>
        </tr>
        <tr>
          <td style='color:#555;'>Phương thức thanh toán:</td>
          <td style='text-align:right;'>" . htmlspecialchars($payment_method) . "</td>
        </tr>
        <tr>
          <td style='color:#555;'>Trạng thái thanh toán:</td>
          <td style='text-align:right;'><b style='color:#e53935;'>Đã thanh toán</b></td>
        </tr>
        <tr>
          <td style='color:#555;'>Trạng thái đơn hàng:</td>
          <td style='text-align:right;'>Đang chờ xác nhận</td>
        </tr>
      </table>
    </div>

    <!-- FOOTER -->
    <div style='padding:20px 30px;text-align:center;font-size:13px;color:#777;border-top:1px solid #eee;'>
      <p style='margin:0;'>Cảm ơn bạn đã mua sắm tại <b>AB Beauty World</b> 💖</p>
      <p style='margin:5px 0 0;'>Nếu bạn có thắc mắc, vui lòng liên hệ qua email: 
        <a href='mailto:ngiangdo76@gmail.com' style='color:#c2185b;'>ngiangdo76@gmail.com</a>
      </p>
      <p style='margin-top:10px;font-size:12px;color:#aaa;'>© " . date('Y') . " AB Beauty World. Mọi quyền được bảo lưu.</p>
    </div>

  </div>
</div>";

      // ✅ Gửi mail
      $mail->Body = $body;

      if ($mail->send()) {
        unset($_SESSION["cart"]);
      } else {
        error_log("❌ Lỗi gửi mail: " . $mail->ErrorInfo);
      }


      // === Commit transaction ===
      $pdo->commit();

      http_response_code(200);
      echo json_encode([
        "success" => true,
        "message" => "✅ Order created successfully",
        "order_id" => $order_id
      ]);
    } catch (Exception $e) {
      $pdo->rollBack();

      http_response_code(200);
      echo json_encode([
        "success" => false,
        "message" => "Transaction failed (but 200 sent)",
        "error" => $e->getMessage()
      ]);
    }
    exit;
  }

  // === Nếu không phải thanh toán thành công ===

  http_response_code(200);
  echo json_encode(["success" => true, "message" => "Ignored webhook", "status" => $status]);
} catch (Throwable $e) {

  http_response_code(200);
  echo json_encode([
    "success" => false,
    "message" => "Received with error (but 200 sent)",
    "error" => $e->getMessage()
  ]);
}

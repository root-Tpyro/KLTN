<?php
trait OrderModel
{
    // Lấy thông tin khách hàng theo id
    public function getCustomerInfo($customer_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM customers WHERE id = :id");
        $query->execute([":id" => $customer_id]);
        return $query->fetch();
    }

    // Lấy giỏ hàng từ session
    public function getCart()
    {
        if (isset($_SESSION["cart"]) && count($_SESSION["cart"]) > 0) {
            return $_SESSION["cart"];
        }
        return [];
    }

    // Tính tổng tiền trong giỏ hàng
    public function cartTotal()
    {
        $total = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $product) {
                $total += $product['price'] * $product['number'];
            }
        }
        return $total;
    }

    // Tạo đơn hàng mới (có áp dụng mã giảm giá)
    // Tạo đơn hàng mới (có áp dụng mã giảm giá + gửi email xác nhận)
    // Tạo đơn hàng mới (có áp dụng mã giảm giá + gửi email xác nhận)
    public function createOrder($customer_id, $payment_method, $cart)
    {
        $conn = Connection::getInstance();

        // 1️⃣ Tính tổng tiền gốc
        $total_price = 0;
        foreach ($cart as $item) {
            $total_price += $item["number"] * $item["price"];
        }

        // 2️⃣ Áp dụng mã giảm giá (nếu có)
        $coupon_id = null;
        $discount_percent = 0;
        if (isset($_SESSION["coupon"])) {
            $coupon = $_SESSION["coupon"];
            $coupon_id = $coupon["id"];
            $discount_percent = $coupon["percent"];

            $discount = ($total_price * $discount_percent) / 100;
            $total_price -= $discount;

            // Cập nhật lượt dùng mã
            $query = $conn->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = :id");
            $query->execute([":id" => $coupon_id]);

            unset($_SESSION["coupon"]);
        }

        // 3️⃣ Lưu đơn hàng
        $query = $conn->prepare("
        INSERT INTO orders (
            customer_id, total_price, create_at, status, payment_method, payment_status, coupon_id
        ) VALUES (
            :customer_id, :total_price, NOW(), 'pending', :payment_method, 'unpaid', :coupon_id
        )
    ");
        $query->execute([
            ":customer_id" => $customer_id,
            ":total_price" => $total_price,
            ":payment_method" => $payment_method,
            ":coupon_id" => $coupon_id
        ]);

        // 4️⃣ Lấy ID đơn hàng
        $order_id = $conn->lastInsertId();

        // 5️⃣ Lưu chi tiết sản phẩm
        foreach ($cart as $product) {
            $this->createOrderDetail($order_id, $product["id"], $product["number"], $product["price"]);
        }

        // 6️⃣ Lấy thông tin khách hàng
        $query = $conn->prepare("SELECT * FROM customers WHERE id = :id");
        $query->execute([":id" => $customer_id]);
        $customer = $query->fetch(PDO::FETCH_OBJ);
        // Lấy thông tin đơn hàng vừa tạo (để lấy đúng thời gian create_at)
        $query = $conn->prepare("SELECT create_at FROM orders WHERE id = :id");
        $query->execute([":id" => $order_id]);
        $order = $query->fetch(PDO::FETCH_OBJ);


        // 7️⃣ Gửi mail xác nhận đơn hàng (COD)
        require_once "PHPMailer-master/src/PHPMailer.php";
        require_once "PHPMailer-master/src/SMTP.php";
        require_once "PHPMailer-master/src/Exception.php";

        $mail = new PHPMailer\PHPMailer\PHPMailer();
        $mail->IsSMTP();
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'ssl';
        $mail->Host = "smtp.gmail.com";
        $mail->Port = 465;
        $mail->IsHTML(true);
        $mail->Username = "ngiangdo76@gmail.com"; // ✅ mail chính thức
        $mail->Password = "ssxjzgrvaehumuyj";     // ✅ app password
        $mail->SetFrom("ngiangdo76@gmail.com", "AB Beauty World");
        $mail->AddAddress($customer->email);
        $mail->CharSet = "UTF-8";
        $mail->Subject = "Xác nhận đơn hàng #$order_id tại AB Beauty World";

        // --- Nội dung mail ---
        $body = "
    <div style='font-family: Arial, sans-serif;'>
        <h2>🧾 Cảm ơn bạn đã đặt hàng tại <b>AB Beauty World</b>!</h2>
        <p>Xin chào <b>{$customer->name}</b>, đơn hàng của bạn đã được tiếp nhận.</p>

        <h3>Chi tiết đơn hàng #$order_id</h3>
        <table border='1' cellpadding='10' cellspacing='0' style='border-collapse:collapse; width:100%;'>
            <tr style='background:#f5f5f5;'>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Thành tiền</th>
            </tr>";

        foreach ($cart as $item) {
            $subtotal = $item["price"] * $item["number"];
            $body .= "
            <tr>
                <td>{$item['name']}</td>
                <td>{$item['number']}</td>
                <td>" . number_format($item['price']) . "đ</td>
                <td>" . number_format($subtotal) . "đ</td>
            </tr>";
        }

        $body = "
<div style='font-family: Arial, sans-serif; background:#f9f9f9; padding:30px;'>
    <div style='max-width:700px; margin:auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>

        <!-- Header -->
        <div style='background:#c2185b; color:white; padding:20px 30px; text-align:center;'>
            <h1 style='margin:0; font-size:24px;'>AB Beauty World</h1>
            <p style='margin:5px 0 0;'>Xác nhận đơn hàng #$order_id</p>
        </div>

        <!-- Body -->
        <div style='padding:30px;'>
            <p style='font-size:16px; color:#333;'>Xin chào <b>{$customer->name}</b>,</p>
            <p style='font-size:15px; color:#555;'>Cảm ơn bạn đã mua sắm tại <b>AB Beauty World</b>! Đơn hàng của bạn đã được tiếp nhận và đang được xử lý.</p>

            <h3 style='margin-top:30px; border-bottom:2px solid #c2185b; padding-bottom:5px; color:#c2185b;'>Chi tiết đơn hàng</h3>

            <table style='width:100%; border-collapse:collapse; margin-top:15px;'>
                <thead>
                    <tr style='background:#f3f3f3; text-align:center;'>
                        <th style='padding:10px; border:1px solid #ddd;'>Sản phẩm</th>
                        <th style='padding:10px; border:1px solid #ddd;'>Số lượng</th>
                        <th style='padding:10px; border:1px solid #ddd;'>Đơn giá</th>
                        <th style='padding:10px; border:1px solid #ddd;'>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>";
        foreach ($cart as $item) {
            $subtotal = $item["price"] * $item["number"];
            $body .= "
                    <tr style='text-align:center;'>
                        <td style='padding:10px; border:1px solid #ddd; text-align:left;'>{$item['name']}</td>
                        <td style='padding:10px; border:1px solid #ddd;'>{$item['number']}</td>
                        <td style='padding:10px; border:1px solid #ddd;'>" . number_format($item['price']) . "đ</td>
                        <td style='padding:10px; border:1px solid #ddd;'>" . number_format($subtotal) . "đ</td>
                    </tr>";
        }
        $body = "
<div style='font-family:Arial,Helvetica,sans-serif;background:#f4f4f4;padding:30px;'>
  <div style='max-width:750px;margin:auto;background:white;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);'>
    
    <!-- HEADER -->
    <div style='background:#c2185b;color:white;padding:25px;text-align:center;'>
  <h1 style='margin:0;font-size:28px;text-transform:uppercase;letter-spacing:1px;'>🧾 Hóa Đơn Đặt Hàng</h1>
<p style='margin:5px 0 0;font-size:14px;color:#ffd1dc;'>AB Beauty World</p>


    </div>

    <!-- ORDER INFO -->
    <div style='padding:25px 30px;border-bottom:2px solid #f1f1f1;'>
      <table style='width:100%;font-size:15px;color:#333;'>
        <tr>
          <td><b>Mã đơn hàng:</b> #$order_id</td>
          <td style='text-align:right;'><b>Ngày đặt:</b> " . date('d/m/Y H:i') . "</td>
        </tr>
        <tr>
          <td colspan='2' style='padding-top:10px;'>
    
         
          </td>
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
            $subtotal = $item["price"] * $item["number"];
            $body .= "
          <tr style='text-align:center;'>
            <td style='padding:10px;border:1px solid #ddd;text-align:left;'>{$item['name']}</td>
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
          <td style='text-align:right;'>" . number_format(array_sum(array_map(fn($i) => $i['price'] * $i['number'], $cart))) . "đ</td>
        </tr>";
        if ($discount_percent > 0) {
            $body .= "
        <tr>
          <td style='color:#555;'>Giảm giá ({$discount_percent}%):</td>
          <td style='text-align:right;'>- " . number_format(($total_price * $discount_percent) / (100 - $discount_percent)) . "đ</td>
        </tr>";
        }
        $shipping_fee = 0; // bạn có thể tính động
        $total_with_shipping = $total_price + $shipping_fee;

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
          <td style='text-align:right;'><b style='color:#e53935;'>Chưa thanh toán</b></td>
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
        $body = "
<div style='font-family:Arial,Helvetica,sans-serif;background:#f4f4f4;padding:30px;'>
  <div style='max-width:750px;margin:auto;background:white;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);'>
    
    <!-- HEADER -->
 <div style='background:linear-gradient(90deg, #c2185b, #e91e63);color:white;padding:30px 20px;text-align:center;'>
  <h1 style='margin:0;font-size:28px;font-weight:bold;letter-spacing:0.5px;'>🧾 HÓA ĐƠN ĐẶT HÀNG </h1>
  <p style='margin:5px 0 0;font-size:14px;color:#ffe4ec;'>Cảm ơn bạn đã mua sắm tại <b>AB Beauty World</b></p>
</div>


    <!-- ORDER INFO -->
    <div style='padding:25px 30px;border-bottom:2px solid #f1f1f1;'>
      <table style='width:100%;font-size:15px;color:#333;'>
        <tr>
          <td><b>Mã đơn hàng:</b> #$order_id</td>
        </tr>
        <tr>
<td style='padding-top:8px;'><b>Ngày đặt:</b> <span style='color:#c2185b;'>" . date('d/m/Y H:i', strtotime($order->create_at)) . "</span></td>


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
            $subtotal = $item["price"] * $item["number"];
            $body .= "
          <tr style='text-align:center;'>
            <td style='padding:10px;border:1px solid #ddd;text-align:left;'>{$item['name']}</td>
            <td style='padding:10px;border:1px solid #ddd;'>{$item['number']}</td>
            <td style='padding:10px;border:1px solid #ddd;'>" . number_format($item['price']) . "đ</td>
            <td style='padding:10px;border:1px solid #ddd;'>" . number_format($subtotal) . "đ</td>
          </tr>";
        }

        $total_price = array_sum(array_map(fn($i) => $i['price'] * $i['number'], $cart));
        $shipping_fee = 0;
        $discount_amount = 0;

        // Nếu có phần trăm giảm
        if ($discount_percent > 0) {
            $discount_amount = ($total_price * $discount_percent) / 100;
        }

        $total_with_shipping = $total_price - $discount_amount + $shipping_fee;

        $body .= "
</tbody>
</table>
</div>

<!-- Tổng kết đơn hàng -->
<div style='padding:25px 30px;background:#fafafa;border-top:2px solid #f1f1f1;'>
  <h3 style='color:#c2185b;margin-bottom:15px;'>Tổng kết đơn hàng</h3>
 <table style='width:100%;font-size:15px;line-height:1.6;'>
  <tr>
    <td style='color:#555;'>Tạm tính:</td>
    <td style='text-align:right;'>" . number_format($total_price) . "đ</td>
  </tr>
  <tr>
    <td style='color:#555;'>Phí vận chuyển:</td>
    <td style='text-align:right;'>0đ</td>
  </tr>";

        if ($discount_percent > 0) {
            // 👉 Nếu có giảm giá thì chỉ hiện dòng Giảm giá, KHÔNG hiện "Không áp dụng"
            $body .= "
  <tr>
    <td style='color:#555;'>Giảm giá ({$discount_percent}%):</td>
    <td style='text-align:right;'>- " . number_format($discount_amount) . "đ</td>
  </tr>";
        } else {
            // 👉 Nếu KHÔNG có mã thì hiện “Không áp dụng”
            $body .= "
  <tr>
    <td style='color:#555;'>Mã giảm giá:</td>
    <td style='text-align:right;'>0đ</td>
  </tr>";
        }

        $body .= "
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
    <td style='text-align:right;'><b style='color:#e53935;'>Chưa thanh toán</b></td>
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


        $mail->Body = $body;

        if ($mail->Send()) {
            unset($_SESSION["cart"]);
        } else {
            error_log("Lỗi gửi mail: " . $mail->ErrorInfo);
        }

        return $order_id;
    }



    // Tạo chi tiết đơn hàng
    public function createOrderDetail($order_id, $product_id, $quantity, $price)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("INSERT INTO orderdetails (order_id, product_id, number, price) 
                                 VALUES (:order_id, :product_id, :quantity, :price)");
        $query->execute([
            ":order_id" => $order_id,
            ":product_id" => $product_id,
            ":quantity" => $quantity,
            ":price" => $price
        ]);
    }
}

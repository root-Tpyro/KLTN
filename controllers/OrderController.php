<?php
include "models/OrderModal.php";
class OrderController extends Controller
{
    use OrderModel;

    public function index()
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION["customer_id"])) {
            header("location:index.php?controller=account&action=login");
            exit;
        }
        $customer = null;
        if (isset($_SESSION["customer_id"])) {
            $customer = $this->getCustomerInfo($_SESSION["customer_id"]);
        }

        // lấy giỏ hàng
        $cart = $this->getCart();
        $total = $this->cartTotal();

        // load view và truyền cả customer + cart
        $this->loadView("OrderView.php", [
            "customer" => $customer,
            "cart" => $cart,
            "total" => $total
        ]);
    }
    public function checkout()
    {
        if (isset($_SESSION["customer_id"]) && isset($_POST["payment_method"])) {
            $customer_id = $_SESSION["customer_id"];
            $payment_method = $_POST["payment_method"];
            $cart = $this->getCart();
            $coupon_id = isset($_SESSION["coupon"]["id"]) ? $_SESSION["coupon"]["id"] : null;

            if (count($cart) > 0) {
                // Tính tổng tiền sau giảm giá nếu có coupon
                $total = $this->cartTotal();
                if ($coupon_id && isset($_SESSION["coupon"]["percent"])) {
                    $discount = $total * ($_SESSION["coupon"]["percent"] / 100);
                    $total -= $discount;
                }

                // Nếu chọn QR thì redirect sang trang QR checkout
                if ($payment_method === "QR") {
                    // Có thể truyền dữ liệu cần thiết qua GET hoặc lưu vào session
                    $_SESSION["qr_cart"] = $cart;
                    $_SESSION["qr_total"] = $total;
                    $_SESSION["qr_coupon"] = isset($_SESSION["coupon"]) ? $_SESSION["coupon"] : null;

                    header("Location: https://lyda-rudish-gabriele.ngrok-free.dev/KLTN/qr/checkout.php");

                    exit;
                }

                // Nếu là COD, Momo, Visa thì tiếp tục tạo order như bình thường
                $order_id = $this->createOrder($customer_id, $payment_method, $cart, $total, $coupon_id);

                unset($_SESSION["cart"]); // xóa giỏ hàng
                header("Location: index.php?controller=order&action=success&id=$order_id");
                exit;
            }
        }

        // Nếu fail thì về lại giỏ hàng
        header("Location: index.php?controller=cart");
        exit;
    }

    public function applyCoupon()
    {
        header('Content-Type: application/json; charset=utf-8');

        $code = isset($_POST["coupon_code"]) ? trim($_POST["coupon_code"]) : "";

        if ($code == "") {
            echo json_encode(["success" => false, "message" => "Vui lòng nhập mã giảm giá!"]);
            session_write_close();
            exit;
        }

        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM coupons WHERE code = :code AND active = 1");
        $query->execute([":code" => $code]);
        $coupon = $query->fetch();

        if ($coupon) {
            $now = date("Y-m-d H:i:s");
            if ($coupon->start_at && $now < $coupon->start_at) {
                echo json_encode(["success" => false, "message" => "Mã này chưa bắt đầu hiệu lực."]);
                session_write_close();
                exit;
            } elseif ($coupon->end_at && $now > $coupon->end_at) {
                echo json_encode(["success" => false, "message" => "Mã này đã hết hạn."]);
                session_write_close();
                exit;
            } elseif ($coupon->total_uses > 0 && $coupon->used_count >= $coupon->total_uses) {
                echo json_encode(["success" => false, "message" => "Mã này đã được dùng hết lượt."]);
                session_write_close();
                exit;
            } else {
                $_SESSION["coupon"] = [
                    "id" => $coupon->id,
                    "code" => $coupon->code,
                    "percent" => $coupon->discount_percent
                ];
                $_SESSION["coupon_once"] = true;

                // ✅ Mở khóa session ngay sau khi ghi xong
                session_write_close();

                echo json_encode([
                    "success" => true,
                    "message" => "Áp dụng mã giảm giá thành công!",
                    "code" => $coupon->code,
                    "discount_percent" => $coupon->discount_percent,
                    "discount_amount" => 0 // JS sẽ tự tính lại nếu cần
                ]);

                exit;
            }
        } else {
            echo json_encode(["success" => false, "message" => "Mã không tồn tại hoặc đã bị vô hiệu hóa."]);
            session_write_close();
            exit;
        }
    }




    public function success()
    {
        // Lấy id đơn hàng từ URL
        $order_id = isset($_GET["id"]) ? $_GET["id"] : 0;

        // Load view hiển thị thông báo thành công
        $this->loadView("SuccessView.php", [
            "order_id" => $order_id
        ]);
    }
    public function removeCoupon()
    {
        unset($_SESSION["coupon"]);
        unset($_SESSION["coupon_message"]); // xóa luôn thông báo nếu có
        header("Location: index.php?controller=order");
        exit;
    }
}

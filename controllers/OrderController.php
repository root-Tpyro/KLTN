<?php
include "models/OrderModal.php";
class OrderController extends Controller
{
    use OrderModel;

    public function index()
    {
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

            if (count($cart) > 0) {
                $order_id = $this->createOrder($customer_id, $payment_method, $cart);

                // Xóa giỏ hàng sau khi lưu thành công
                unset($_SESSION["cart"]);

                // Chuyển hướng sang trang thông báo hoặc chi tiết đơn hàng
                header("Location: index.php?controller=order&action=success&id=$order_id");
                exit;
            }
        }

        // Nếu fail thì về lại trang giỏ hàng
        header("Location: index.php?controller=cart");
    }

    public function applyCoupon()
    {
        $code = isset($_POST["coupon_code"]) ? trim($_POST["coupon_code"]) : "";

        if ($code == "") {
            $_SESSION["coupon_message"] = "Vui lòng nhập mã giảm giá!";
            header("Location: index.php?controller=order");
            exit;
        }

        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM coupons WHERE code = :code AND active = 1");
        $query->execute([":code" => $code]);
        $coupon = $query->fetch();

        if ($coupon) {
            $now = date("Y-m-d H:i:s");
            if ($coupon->start_at && $now < $coupon->start_at) {
                $_SESSION["coupon_message"] = "Mã này chưa bắt đầu hiệu lực.";
            } elseif ($coupon->end_at && $now > $coupon->end_at) {
                $_SESSION["coupon_message"] = "Mã này đã hết hạn.";
            } elseif ($coupon->total_uses > 0 && $coupon->used_count >= $coupon->total_uses) {
                $_SESSION["coupon_message"] = "Mã này đã được dùng hết lượt.";
            } else {
                // Áp dụng mã, KHÔNG tạo thông báo thành công
                $_SESSION["coupon"] = [
                    "id" => $coupon->id,
                    "code" => $coupon->code,
                    "percent" => $coupon->discount_percent
                ];
            }
        } else {
            $_SESSION["coupon_message"] = "Mã không tồn tại hoặc đã bị vô hiệu hóa.";
        }

        header("Location: index.php?controller=order");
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
        header("Location: index.php?controller=order");
    }
}

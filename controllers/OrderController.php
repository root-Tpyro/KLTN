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
    public function success()
    {
        // Lấy id đơn hàng từ URL
        $order_id = isset($_GET["id"]) ? $_GET["id"] : 0;

        // Load view hiển thị thông báo thành công
        $this->loadView("SuccessView.php", [
            "order_id" => $order_id
        ]);
    }
}

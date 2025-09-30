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

        // load view và truyền cả customer + cart
        $this->loadView("OrderView.php", [
            "customer" => $customer,
            "cart" => $cart
        ]);
    }
}

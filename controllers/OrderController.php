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
        $this->loadView("OrderView.php", ["customer" => $customer]);
    }
}

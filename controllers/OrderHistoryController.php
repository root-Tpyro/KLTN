<?php
include "models/OrderHistoryModel.php";

class OrderHistoryController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new OrderHistoryModel();
    }

    public function index()
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION["customer_id"])) {
            header("location:index.php?controller=account&action=login");
            exit;
        }

        $customer_id = $_SESSION["customer_id"];
        $orders = $this->model->getOrdersByCustomer($customer_id);

        // Gắn danh sách sản phẩm cho từng đơn hàng
        foreach ($orders as $order) {
            $order->products = $this->model->getOrderDetails($order->id);
        }

        // Load view
        $this->loadView("OrderHistoryView.php", ["orders" => $orders]);
    }

    public function cancel()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        if ($id > 0) {
            $this->model->cancelOrder($id);
        }

        header("location:index.php?controller=orderhistory");
        exit;
    }
}

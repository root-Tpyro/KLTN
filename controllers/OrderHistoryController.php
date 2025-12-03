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

        foreach ($orders as $order) {
            // Lấy danh sách sản phẩm
            $order->products = $this->model->getOrderDetails($order->id);

            // Tính tổng tiền sản phẩm trước giảm
            $totalBefore = 0;
            foreach ($order->products as $p) {
                $totalBefore += $p->price * $p->quantity;
            }

            // Tính ra số tiền giảm
            if (!empty($order->discount_percent)) {
                $order->discount_amount = ($totalBefore * $order->discount_percent) / 100;
            } else {
                $order->discount_amount = 0;
            }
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
    public function returnRequest()
    {
        if (!isset($_SESSION["customer_id"])) {
            echo "not_logged_in";
            return;
        }

        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $reason = isset($_POST["return_reason"]) ? trim($_POST["return_reason"]) : "";

        if ($id > 0 && $reason != "") {
            $this->model->saveReturnRequest($id, $reason);
            echo "success";
            return;
        }

        echo "error";
    }
}

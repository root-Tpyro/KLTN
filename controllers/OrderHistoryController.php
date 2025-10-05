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
        if (!isset($_SESSION["customer_id"])) {
            header("location:index.php?controller=account&action=login");
            exit;
        }
        $customer_id = $_SESSION["customer_id"];
        $orders = $this->model->getOrdersByCustomer($customer_id);

        // Dùng loadView thay vì include
        $this->loadView("OrderHistoryView.php", ["orders" => $orders]);
    }

    public function detail()
    {
        if (!isset($_SESSION["customer_id"])) {
            header("location:index.php?controller=account&action=login");
            exit;
        }
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $order = $this->model->getOrder($id);
        $orderDetails = $this->model->getOrderDetails($id);

        // Dùng loadView thay vì include
        $this->loadView("OrderHistoryDetailView.php", [
            "order" => $order,
            "orderDetails" => $orderDetails
        ]);
    }
}

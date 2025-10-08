<?php
include "models/OrdersModel.php";

class OrdersController extends Controller
{
    use OrdersModel;

    // Trang danh sách đơn hàng
    public function index()
    {
        $recordPerPage = 25; // số bản ghi/trang
        $numPage = ceil($this->modelTotal() / $recordPerPage);
        $listRecord = $this->modelRead($recordPerPage);
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        $this->loadView("OrdersView.php", [
            "listRecord" => $listRecord,
            "numPage" => $numPage,
            "key" => $key
        ]);
    }

    // Xác nhận đã giao hàng
    public function delivery()
    {
        $id = isset($_GET["id"]) ? $_GET["id"] : 0;
        $this->modelDelivery($id);
        echo "<script>location.href='index.php?controller=orders';</script>";
    }

    // Chi tiết đơn hàng
    public function detail()
    {
        $id = isset($_GET["id"]) ? $_GET["id"] : 0;
        $data = $this->modelListOrderDetails($id);
        $this->loadView("OrderDetailView.php", ["data" => $data, "id" => $id]);
    }
}

<?php
include "models/OrdersModel.php"; // ✅ Quan trọng: nạp model

class OrdersController extends Controller
{
    use OrdersModel;
    // =======================
    // DUYỆT YÊU CẦU HOÀN HÀNG
    // =======================
    public function approveReturn()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        if ($id > 0) {
            $this->modelApproveReturn($id);
        }

        echo json_encode(["success" => true]);
    }

    // ========================
    // TỪ CHỐI YÊU CẦU HOÀN HÀNG
    // ========================
    public function rejectReturn()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        if ($id > 0) {
            $this->modelRejectReturn($id);
        }

        echo json_encode(["success" => true]);
    }

    // ✅ Trang danh sách đơn hàng
    public function index()
    {
        // --- Số lượng hiển thị mỗi trang ---
        $recordPerPage = 15;

        // --- Lấy tham số tìm kiếm & trạng thái ---
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $status = isset($_GET["status"]) ? $_GET["status"] : "all";

        // --- Lấy danh sách đơn hàng theo trang ---
        $listRecord = $this->modelRead($recordPerPage, $status);

        // --- Tính tổng số trang ---
        $numPage = ceil($this->modelTotal($status) / $recordPerPage);

        // --- Danh sách trạng thái ---
        $statuses = ["all", "pending", "processing", "shipping", "completed", "canceled", "returned"];

        // --- Đếm số lượng đơn theo trạng thái ---
        $statusCounts = [];
        foreach ($statuses as $st) {
            $statusCounts[$st] = $this->modelCountOrdersByStatus($st);
        }

        // --- Gửi dữ liệu sang view ---
        $this->loadView("OrdersView.php", [
            "listRecord" => $listRecord,
            "numPage" => $numPage,
            "key" => $key,
            "status" => $status,
            "statusCounts" => $statusCounts
        ]);
    }

    // ✅ Cập nhật trạng thái đơn hàng (qua AJAX hoặc form)
    public function updateStatus()
    {
        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        $status = isset($_POST["status"]) ? $_POST["status"] : "";

        if ($id > 0 && $status != "") {
            $this->modelUpdateStatus($id, $status);
        }

        // Reload lại trang đơn hàng
        header("Location: index.php?controller=orders");
    }




    // ✅ Trang chi tiết đơn hàng
    public function detail()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        // Lấy chi tiết đơn hàng
        $data = $this->modelListOrderDetails($id);

        // Lấy thông tin đơn hàng
        $order = $this->modelGetOrders($id);

        // Lấy thông tin khách hàng
        $customer = $this->modelGetCustomers($order->customer_id);

        // Tổng tiền
        $total = $this->modelTotalOrder($id);

        // Gửi sang view
        $this->loadView("OrderDetailView.php", [
            "data" => $data,
            "order" => $order,
            "customer" => $customer,
            "total" => $total,
            "id" => $id
        ]);
    }
}

<?php
include "models/OrderDetailModel.php";

class OrderDetailController extends Controller
{
    use OrderDetailModel;

    // =============================
    // ✔ Trang chi tiết đơn hàng của khách hàng
    // =============================
    public function index()
    {
        // Lấy ID đơn hàng từ URL
        $order_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        // Nếu không có ID → quay lại danh sách đơn hàng
        if ($order_id <= 0) {
            header("Location: index.php?controller=customerOrders");
            exit;
        }

        // Kiểm tra đăng nhập khách hàng
        if (!isset($_SESSION["customer_id"])) {
            header("Location: index.php?controller=account&action=login");
            exit;
        }

        $customer_id = $_SESSION["customer_id"];

        // Lấy thông tin đơn hàng
        $order = $this->getOrderById($order_id);

        // Nếu đơn không tồn tại hoặc không thuộc về khách đã đăng nhập → chặn
        if (!$order || $order->customer_id != $customer_id) {
            header("Location: index.php?controller=customerOrders");
            exit;
        }

        // Lấy danh sách sản phẩm
        $items = $this->getOrderItems($order_id);

        // Tổng tiền trước giảm giá
        $totalBefore = $this->getOrderTotalBeforeDiscount($order_id);

        // Tính tiền giảm
        $discount = 0;
        if (!empty($order->discount_percent)) {
            $discount = $totalBefore * ($order->discount_percent / 100);
        }

        // Tổng sau giảm giá
        $totalAfter = $totalBefore - $discount;

        // Load sang view
        $this->loadView("OrderDetailView.php", [
            "order" => $order,
            "items" => $items,
            "totalBefore" => $totalBefore,
            "discount" => $discount,
            "totalAfter" => $totalAfter,
            "order_id" => $order_id
        ]);
    }
    public function returnRequest()
    {
        $id = $_GET["id"];
        $reason = $_POST["return_reason"];

        $conn = Connection::getInstance();
        $query = $conn->prepare("
        UPDATE orders 
        SET 
            return_reason = :reason,
            return_status = 'pending'
        WHERE id = :id
    ");
        $query->execute([
            ":reason" => $reason,
            ":id" => $id
        ]);

        echo "success";
    }
}

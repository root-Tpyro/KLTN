<?php 
// Nạp model
include "models/PurchaseOrdersModel.php";

class PurchaseOrdersController extends Controller {
    use PurchaseOrdersModel;

    // ======================
    //  DANH SÁCH PHIẾU NHẬP
    // ======================
    public function index() {
        $recordPerPage = 20;
        $data = $this->modelRead($recordPerPage);
        $numPage = ceil($this->modelTotal() / $recordPerPage);

        $this->loadView("PurchaseOrdersView.php", [
            "data" => $data,
            "numPage" => $numPage
        ]);
    }

    // ======================
    //  FORM THÊM MỚI
    // ======================
    public function create() {
        $action = "index.php?controller=purchaseorders&action=createPost";
        $suppliers = $this->listSuppliers();
        // Khi chưa chọn nhà cung cấp → chưa load sản phẩm
        $products = [];

        $this->loadView("PurchaseOrdersForm.php", [
            "action" => $action,
            "suppliers" => $suppliers,
            "products" => $products
        ]);
    }

    // ======================
    //  XỬ LÝ THÊM MỚI PHIẾU NHẬP
    // ======================
    public function createPost() {
        if (empty($_POST["supplier_id"])) {
            $_SESSION["error"] = "Vui lòng chọn nhà cung cấp.";
            $this->redirect("index.php?controller=purchaseorders&action=create");
            return;
        }

        if (empty($_POST["products"]) || !is_array($_POST["products"])) {
            $_SESSION["error"] = "Vui lòng chọn ít nhất một sản phẩm để nhập.";
            $this->redirect("index.php?controller=purchaseorders&action=create");
            return;
        }

        $this->modelCreate();
        $_SESSION["success"] = "✅ Đã thêm phiếu nhập thành công!";
        $this->redirect("index.php?controller=purchaseorders");
    }

    // ======================
    //  CHI TIẾT PHIẾU NHẬP
    // ======================
    public function detail() {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;
        $record = $this->modelGetRecord($id);

        if (!$record) {
            $_SESSION["error"] = "Không tìm thấy phiếu nhập có ID: $id.";
            $this->redirect("index.php?controller=purchaseorders");
            return;
        }

        $details = $this->getOrderDetails($id);

        // ⚠️ Đảm bảo View file đúng tên: PurchaseOrdersDetailView.php
        $this->loadView("PurchaseOrdersDetailView.php", [
            "record" => $record,
            "details" => $details
        ]);
    }

    // ======================
    //  XÓA PHIẾU NHẬP
    // ======================
    public function delete() {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;

        if ($id > 0) {
            $this->modelDelete($id);
            $_SESSION["success"] = "🗑️ Đã xóa phiếu nhập thành công.";
        } else {
            $_SESSION["error"] = "Không thể xóa phiếu nhập này.";
        }

        $this->redirect("index.php?controller=purchaseorders");
    }

    // ======================
    //  AJAX: LẤY SẢN PHẨM THEO NHÀ CUNG CẤP
    // ======================
    public function getProductsBySupplier() {
        header("Content-Type: application/json; charset=UTF-8");

        $supplier_id = isset($_GET["supplier_id"]) ? (int)$_GET["supplier_id"] : 0;
        if ($supplier_id <= 0) {
            echo json_encode([]);
            exit;
        }

        // 🔹 Lấy sản phẩm theo supplier (có cả giá nhập)
        $products = $this->listProductsBySupplier($supplier_id);

        // 🔹 Chuyển về JSON, format đẹp
        echo json_encode(array_map(function($p) {
            return [
                "id" => (int)$p->id,
                "name" => $p->name,
                "import_price" => (float)$p->import_price
            ];
        }, $products), JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ======================
    //  HỖ TRỢ CHUYỂN HƯỚNG
    // ======================
    private function redirect($url) {
        header("Location: $url");
        exit;
    }
}
?>

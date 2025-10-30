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
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $numPage = ceil($this->modelTotal($key) / $recordPerPage);
        $data = $this->modelRead($recordPerPage, $key);

        $this->loadView("PurchaseOrdersView.php", [
            "data" => $data,
            "numPage" => $numPage,
            "key" => $key
        ]);
    }

    // ======================
    //  FORM THÊM MỚI
    // ======================
    public function create() {
        $action = "index.php?controller=purchaseorders&action=createPost";
        $suppliers = $this->listSuppliers();
        $products = $this->listProducts();

        $this->loadView("PurchaseOrdersForm.php", [
            "action" => $action,
            "suppliers" => $suppliers,
            "products" => $products
        ]);
    }

    // ======================
    //  XỬ LÝ THÊM MỚI
    // ======================
    public function createPost() {
        if (empty($_POST["supplier_id"]) || empty($_POST["product_id"])) {
            $_SESSION["error"] = "Vui lòng chọn nhà cung cấp và sản phẩm.";
            $this->redirect("index.php?controller=purchaseorders&action=create");
            return;
        }

        $this->modelCreate();
        $_SESSION["success"] = "Đã thêm phiếu nhập thành công!";
        $this->redirect("index.php?controller=purchaseorders");
    }

    // ======================
    //  FORM CHỈNH SỬA
    // ======================
    public function update() {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;
        $record = $this->modelGetRecord($id);

        if (!$record) {
            $_SESSION["error"] = "Không tìm thấy phiếu nhập cần sửa.";
            $this->redirect("index.php?controller=purchaseorders");
            return;
        }

        $action = "index.php?controller=purchaseorders&action=updatePost&id=$id";
        $suppliers = $this->listSuppliers();
        $products = $this->listProducts();

        $this->loadView("PurchaseOrdersForm.php", [
            "record" => $record,
            "action" => $action,
            "suppliers" => $suppliers,
            "products" => $products
        ]);
    }

    // ======================
    //  XỬ LÝ CẬP NHẬT
    // ======================
    public function updatePost() {
        if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
            $_SESSION["error"] = "ID phiếu nhập không hợp lệ.";
            $this->redirect("index.php?controller=purchaseorders");
            return;
        }

        $this->modelUpdate();
        $_SESSION["success"] = "Cập nhật phiếu nhập thành công!";
        $this->redirect("index.php?controller=purchaseorders");
    }

    // ======================
    //  XÓA PHIẾU NHẬP
    // ======================
    public function delete() {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;

        if ($id > 0) {
            $this->modelDelete($id);
            $_SESSION["success"] = "Đã xóa phiếu nhập.";
        } else {
            $_SESSION["error"] = "Không thể xóa phiếu nhập này.";
        }

        $this->redirect("index.php?controller=purchaseorders");
    }

    // ======================
    //  HÀM HỖ TRỢ CHUYỂN HƯỚNG
    // ======================
    private function redirect($url) {
        header("Location: $url");
        exit;
    }
}
?>

<?php
// Load model
// Đảm bảo file Connection.php đã được include trong Controller.php hoặc nơi khác
include "models/FlashSalesModel.php";

class FlashSalesController extends Controller {
    
    // dùng model
    use FlashSalesModel;

    // =====================================
    // LIST FLASH SALES (ADMIN)
    // =====================================
    public function index() {
        // Sử dụng giá trị mặc định cho số bản ghi trên mỗi trang
        $recordPerPage = 20;
        
        // Lấy tổng số bản ghi (đã sửa lỗi lọc ngày trong Model)
        $totalRecords = $this->modelTotal();
        $numPage = ceil($totalRecords / $recordPerPage);

        // Lấy dữ liệu phân trang
        $data = $this->modelRead($recordPerPage);

        $this->loadView("FlashSalesView.php", [
            "data" => $data,
            "numPage" => $numPage
        ]);
    }

    // ---

    // =====================================
    // CREATE
    // =====================================
    public function create() {
        // Link action form
        $action = "index.php?controller=flashsales&action=createPost";

        // danh sách slot + sản phẩm
        $slots = $this->getSlots();
        $products = $this->modelListProducts(); // Hàm này được định nghĩa ở cuối Controller

        // load view
        $this->loadView("FlashSalesForm.php", [
            "action" => $action,
            "slots" => $slots,
            "products" => $products
        ]);
    }

    public function createPost() {
        // Kiểm tra phương thức POST
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
             $this->modelCreate();
        }
        header("location:index.php?controller=flashsales");
        exit; // Dùng exit sau header để đảm bảo chuyển hướng
    }

    // ---

    // =====================================
    // UPDATE
    // =====================================
    public function update() {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $record = $this->modelGetRecord($id);
        
        // Kiểm tra xem bản ghi có tồn tại không
        if (empty($record)) {
            header("location:index.php?controller=flashsales&err=notfound");
            exit;
        }

        $action = "index.php?controller=flashsales&action=updatePost&id=$id";
        
        $slots = $this->getSlots();
        $products = $this->modelListProducts();

        $this->loadView("FlashSalesForm.php", [
            "record" => $record,
            "action" => $action,
            "slots" => $slots,
            "products" => $products
        ]);
    }

    public function updatePost() {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        
        // Kiểm tra phương thức POST
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $this->modelUpdate($id);
        }
        header("location:index.php?controller=flashsales");
        exit;
    }

    // ---

    // =====================================
    // DELETE
    // =====================================
    public function delete() {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        
        // KHUYẾN NGHỊ: Kiểm tra sự tồn tại trước khi xóa để nhất quán
        $record = $this->modelGetRecord($id);

        if (!empty($record)) {
            $this->modelDelete($id);
        }

        header("location:index.php?controller=flashsales");
        exit;
    }

    // ---

    // =====================================
    // HELPER: LẤY DANH SÁCH SẢN PHẨM
    // =====================================
    public function modelListProducts(){
        $conn = Connection::getInstance();
        // Giả định Connection::getInstance() đã được định nghĩa và trả về kết nối PDO
        
        $query = $conn->query("SELECT id, name, price FROM products ORDER BY name ASC");
        return $query->fetchAll();
    }
}
?>
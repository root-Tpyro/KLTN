<?php
// Load file model
include "models/BrandsModel.php";

class BrandsController extends Controller
{
    // Kế thừa class BrandsModel
    use BrandsModel;

    // Liệt kê danh sách thương hiệu
    public function index()
    {
        $recordPerPage = 20;
        $numPage = ceil($this->modelTotal() / $recordPerPage);
        $data = $this->modelRead($recordPerPage);
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        // Gọi view
        $this->loadView("BrandsView.php", [
            "data" => $data,
            "numPage" => $numPage,
            "key" => $key
        ]);
    }

    // Hiển thị form thêm mới
    public function create()
    {
        $action = "index.php?controller=brands&action=createPost";
        $this->loadView("BrandsForm.php", ["action" => $action]);
    }

    // Xử lý thêm mới
    public function createPost()
    {
        $this->modelCreate();
        header("Location: index.php?controller=brands");
        exit;
    }

    // Hiển thị form cập nhật
    public function update()
    {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;
        $record = $this->modelGetRecord($id);

        if (!$record) {
            header("Location: index.php?controller=brands");
            exit;
        }

        $action = "index.php?controller=brands&action=updatePost&id=$id";
        $this->loadView("BrandsForm.php", [
            "record" => $record,
            "action" => $action
        ]);
    }

    // Xử lý cập nhật
    public function updatePost()
    {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;
        $this->modelUpdate($id);
        header("Location: index.php?controller=brands");
        exit;
    }

    // Xóa thương hiệu
    public function delete()
    {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;
        $this->modelDelete($id);
        header("Location: index.php?controller=brands");
        exit;
    }
}
?>

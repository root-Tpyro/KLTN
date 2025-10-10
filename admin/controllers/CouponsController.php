<?php
// Load file model
include "models/CouponsModel.php";

class CouponsController extends Controller
{
    use CouponsModel;

    // Liệt kê danh sách mã giảm giá
    public function index()
    {
        $recordPerPage = 6;
        $numPage = ceil($this->modelTotal() / $recordPerPage);
        $data = $this->modelRead($recordPerPage);
        $this->loadView("CouponsView.php", ["data" => $data, "numPage" => $numPage]);
    }

    // Cập nhật mã giảm giá
    public function update()
    {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
        $action = "index.php?controller=coupons&action=updatePost&id=$id";
        $record = $this->modelGetRecord($id);
        $this->loadView("CouponsForm.php", ["record" => $record, "action" => $action]);
    }

    // Xử lý cập nhật mã giảm giá
    public function updatePost()
    {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
        $this->modelUpdate($id);
        header("location:index.php?controller=coupons");
    }

    // Thêm mới mã giảm giá
    public function create()
    {
        $action = "index.php?controller=coupons&action=createPost";
        $this->loadView("CouponsForm.php", ["action" => $action]);
    }

    // Xử lý thêm mã giảm giá
    public function createPost()
    {
        $this->modelCreate();
        header("location:index.php?controller=coupons");
    }

    // Xóa mã giảm giá
    public function delete()
    {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
        $this->modelDelete($id);
        header("location:index.php?controller=coupons");
    }
}

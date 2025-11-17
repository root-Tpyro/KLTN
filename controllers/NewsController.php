<?php
// Load file model
include "models/NewsModel.php";

class NewsController extends Controller
{
    use NewsModel;

    // Danh sách tin tức (có phân trang)
    public function index()
    {
        $recordPerPage = 20;

        // Tổng số bản ghi
        $totalRecords = $this->modelTotal();
        $numPage = ceil($totalRecords / $recordPerPage);

        // Lấy dữ liệu tin tức
        $data = $this->modelRead($recordPerPage);

        // Gọi View
        $this->loadView("NewsView.php", [
            "data" => $data,
            "numPage" => $numPage
        ]);
    }

    // Trang chi tiết tin tức
    public function detail()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        // Lấy thông tin bài viết
        $record = $this->modelGetRecord($id);

        // Kiểm tra tồn tại
        if (!$record) {
            die("Bài viết không tồn tại hoặc đã bị xóa.");
        }

        // Load View
        $this->loadView("NewsDetailView.php", [
            "record" => $record
        ]);
    }
}
?>

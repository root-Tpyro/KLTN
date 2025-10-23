<?php
// load file model
include "models/SearchModel.php";

class SearchController extends Controller
{
    use SearchModel;

    // --- [1] Trang kết quả tìm kiếm đầy đủ ---
    public function index()
    {
        $recordPerPage = 20;
        $total = $this->modelTotal();
        $numPage = $total > 0 ? ceil($total / $recordPerPage) : 1;
        $data = $this->modelRead($recordPerPage);

        // Truyền dữ liệu sang View
        $this->loadView("SearchView.php", compact("data", "numPage"));
    }

    // --- [2] API AJAX để hiển thị sản phẩm gợi ý khi gõ ---
    public function ajaxSearch()
    {
        // Lấy từ khóa người dùng gõ
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        // Nếu rỗng thì không trả gì cả
        if ($key == "") {
            return;
        }

        // Lấy dữ liệu từ Model
        $results = $this->modelAjaxSearch($key);

        // Nếu không có sản phẩm
        if (empty($results)) {
            echo "<div class='suggest-empty'>Không tìm thấy sản phẩm</div>";
            return;
        }

        // Trả về HTML hiển thị gợi ý
        foreach ($results as $item) {
            $price = number_format($item->price);
            $photo = htmlspecialchars($item->photo);
            $name  = htmlspecialchars($item->name);

            echo "
                <div class='suggest-item'>
                    <a href='index.php?controller=products&action=detail&id={$item->id}'>
                        <img src='assets/upload/products/{$photo}' alt='{$name}'>
                        <div class='info'>
                            <span class='name'>{$name}</span>
                            <span class='price'>{$price}₫</span>
                        </div>
                    </a>
                </div>
            ";
        }
    }
}

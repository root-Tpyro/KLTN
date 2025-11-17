<?php
// Load file model
include "models/HomeModel.php";

class HomeController extends Controller
{
    use HomeModel;

    public function index()
    {
        // Lấy sản phẩm nổi bật
        $hotProducts = $this->modelHotProducts();

        // Lấy đúng 3 danh mục hiển thị
        $categories = $this->modelGetCategories();

        // Danh mục hợp lệ cho trang chủ
        $allowedCategoryIds = [42, 43, 41];

        // Lọc các danh mục hợp lệ (phòng trường hợp trong DB thay đổi)
        $filteredCategories = array_filter($categories, function($cat) use ($allowedCategoryIds) {
            return in_array($cat->id, $allowedCategoryIds);
        });

        // Lấy sản phẩm theo từng danh mục
        $categoryProducts = [];
        foreach ($filteredCategories as $category) {

            // ID 41 = Nước hoa → lấy toàn bộ
            if ($category->id == 41) {
                $categoryProducts[$category->id] = $this->modelGetProducts($category->id);
            }
            // Các danh mục khác lấy tối đa 6
            else {
                $categoryProducts[$category->id] = $this->modelGetProductsLimit($category->id, 6);
            }
        }

        // Tin tức nổi bật
        $hotNews = $this->modelGetHotNews();

        // Gọi view + truyền dữ liệu
        $this->loadView("HomeView.php", [
            "hotProducts"       => $hotProducts,
            "categories"        => $filteredCategories,
            "categoryProducts"  => $categoryProducts,
            "hotNews"           => $hotNews
        ]);
    }

    // API trả dữ liệu biểu đồ doanh thu (15 ngày gần nhất)
    public function revenueChartData()
    {
        $data = $this->modelRevenueLast15Days();

        $labels = [];
        $revenues = [];

        foreach ($data as $row) {
            $labels[] = date("d/m", strtotime($row->order_date));
            $revenues[] = (float)$row->revenue;
        }

        header('Content-Type: application/json');
        echo json_encode([
            "labels" => $labels,
            "revenues" => $revenues
        ]);
    }
}
?>

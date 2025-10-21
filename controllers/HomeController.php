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

        // Lấy toàn bộ danh mục hiển thị ở trang chủ
        $categories = $this->modelGetCategories();

        // 👉 Giữ lại đúng 3 danh mục cần hiển thị
        $allowedCategoryIds = [42, 43, 41]; // Chăm Sóc Da Mặt, Make Up, Nước hoa

        $filteredCategories = array_filter($categories, function($cat) use ($allowedCategoryIds) {
            return in_array($cat->id, $allowedCategoryIds);
        });

        // Lấy sản phẩm cho từng danh mục
        $categoryProducts = [];
        foreach ($filteredCategories as $category) {
            if ($category->id == 41) { // Nước hoa
                // Hiển thị toàn bộ (gồm cả con như 46, 47)
                $categoryProducts[$category->id] = $this->modelGetProducts($category->id);
            } else {
                // Chăm sóc da mặt & Make up: tối đa 6 sản phẩm
                $categoryProducts[$category->id] = $this->modelGetProductsLimit($category->id, 6);
            }
        }

        // Tin tức nổi bật
        $hotNews = $this->modelGetHotNews();

        // Gọi view
        $this->loadView("HomeView.php", [
            "hotProducts" => $hotProducts,
            "categories" => $filteredCategories,
            "categoryProducts" => $categoryProducts,
            "hotNews" => $hotNews
        ]);
    }

    // === API: dữ liệu biểu đồ doanh thu 15 ngày gần nhất ===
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

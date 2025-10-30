<?php
include "models/HomeModel.php";

class HomeController extends Controller
{
	use HomeModel;

	public function __construct()
	{
		$this->authentication();
	}

	public function index()
	{
		$filterType = $_GET['filter_type'] ?? '';
		$year       = $_GET['year'] ?? date('Y');
		$month      = $_GET['month'] ?? '';
		$yearOnly   = $_GET['year_only'] ?? '';
		$weekOption = $_GET['week_option'] ?? '';
		$from       = $_GET['from'] ?? '';
		$to         = $_GET['to'] ?? '';

		$totalOrders    = $this->getTotalOrders();
		$totalPosts     = $this->getTotalPosts();
		$totalProducts  = $this->getTotalProducts();
		$totalCustomers = $this->getTotalCustomers();

		if (empty($filterType)) {
			$filterType = 'default_year';
		}

		$filterData = $this->getFilteredStatistics($filterType, $year, $month, $yearOnly, $weekOption, $from, $to);

		// ✅ Lọc category theo thời gian đã chọn
		$categorySales = [];
		if (!empty($filterData["category_sales"])) {
			foreach ($filterData["category_sales"] as $item) {
				$categorySales[$item->category_name] = (int)$item->total_sold;
			}
		}

		$topCustomers = $this->getTopCustomers();
		$recordPerPage = 10;
		$topProducts = $this->getTopProducts($recordPerPage);
		$numPages = $this->getTopProductsTotalPage($recordPerPage);

		$this->loadView("HomeView.php", [
			"totalOrders"     => $totalOrders,
			"totalPosts"      => $totalPosts,
			"totalProducts"   => $totalProducts,
			"totalCustomers"  => $totalCustomers,
			"filterType"      => $filterType,
			"monthlyRevenue"  => $filterData["revenue"],
			"monthlyOrders"   => $filterData["orders"],
			"categorySales"   => $categorySales, // 👈 lấy từ dữ liệu đã lọc
			"topCustomers"    => $topCustomers,
			"topProducts"     => $topProducts,
			"numPages"        => $numPages
		]);
	}
}

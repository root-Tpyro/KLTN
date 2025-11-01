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
		$quarter    = $_GET['quarter'] ?? '';
		$yearOnly   = $_GET['year_only'] ?? '';

		// Ưu tiên năm được chọn
		$selectedYear = !empty($yearOnly) ? $yearOnly : $year;

		// ✅ Tổng đơn hàng theo năm
		$totalOrders = $this->getTotalOrdersByYear($selectedYear);

		// ✅ Top khách hàng theo năm
		$topCustomers = $this->getTopCustomersByYear($selectedYear);

		// ✅ Các thống kê khác
		$totalPosts     = $this->getTotalPosts();
		$totalProducts  = $this->getTotalProducts();
		$totalCustomers = $this->getTotalCustomers();

		if (empty($filterType)) {
			$filterType = 'default_year';
		}

		// ✅ Lấy dữ liệu thống kê theo bộ lọc
		$filterData = $this->getFilteredStatistics(
			$filterType,
			$year,
			$month,
			$yearOnly,
			$_GET['week_option'] ?? null,
			$_GET['from'] ?? null,
			$_GET['to'] ?? null
		);


		// ✅ Gom dữ liệu category
		$categorySales = [];
		if (!empty($filterData["category_sales"])) {
			foreach ($filterData["category_sales"] as $item) {
				$categorySales[$item->category_name] = (float)$item->total_revenue;
			}
		}

		// ✅ Lấy top sản phẩm (giữ nguyên)
		$recordPerPage = 10;
		$topProducts = $this->getTopProducts($recordPerPage, $selectedYear);

		$numPages = $this->getTopProductsTotalPage($recordPerPage);

		// ✅ Gửi dữ liệu ra view
		$this->loadView("HomeView.php", [
			"totalOrders"     => $totalOrders,
			"totalPosts"      => $totalPosts,
			"totalProducts"   => $totalProducts,
			"totalCustomers"  => $totalCustomers,
			"filterType"      => $filterType,
			"monthlyRevenue"  => $filterData["revenue"],
			"monthlyOrders"   => $filterData["orders"],
			"categorySales"   => $categorySales,
			"topCustomers"    => $topCustomers,
			"topProducts"     => $topProducts,
			"numPages"        => $numPages
		]);
	}
}

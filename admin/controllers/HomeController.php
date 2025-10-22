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
		// gọi các hàm trong model
		$totalOrders = $this->getTotalOrders();
		$totalPosts = $this->getTotalPosts();
		$totalProducts = $this->getTotalProducts();
		$totalCustomers = $this->getTotalCustomers();
		$monthlyRevenue = $this->getMonthlyRevenue();
		$monthlyOrders = $this->getMonthlyOrders();



		// đẩy dữ liệu qua view
		$this->loadView("HomeView.php", [
			"totalOrders" => $totalOrders,
			"totalPosts" => $totalPosts,
			"totalProducts" => $totalProducts,
			"totalCustomers" => $totalCustomers,
			"monthlyRevenue" => $monthlyRevenue,
			"monthlyOrders" => $monthlyOrders
		]);
	}
}

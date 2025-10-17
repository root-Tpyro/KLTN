<?php
include "models/ProductsModel.php";

class ProductsController extends Controller
{
	use ProductsModel;

	public function list()
	{
		$this->layoutPath = "LayoutTrangChu.php";
		$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
		$categoriesPerPage = 2;
		$offset = ($currentPage - 1) * $categoriesPerPage;

		$categories = $this->modelGetCategoriesPaginated($categoriesPerPage, $offset);

		$products = [];
		foreach ($categories as $category) {
			$products[$category->id] = $this->modelGetProducts($category->id);
		}

		$totalCategories = $this->modelTotalCategories();
		$totalPages = ceil($totalCategories / $categoriesPerPage);

		$this->loadView("ProductListView.php", [
			'categories' => $categories,
			'products' => $products,
			'currentPage' => $currentPage,
			'totalPages' => $totalPages
		]);
	}

	public function categories()
	{
		$this->layoutPath = "LayoutTrangChu.php";
		$recordPerPage = 20;
		$numPage = ceil($this->modelTotal() / $recordPerPage);
		$data = $this->modelRead($recordPerPage);

		$category_id = isset($_GET["category_id"]) ? (int)$_GET["category_id"] : 0;
		$subcategories = $this->modelGetSubCategories($category_id);
		$brands = $this->modelGetBrands($category_id);

		$this->loadView("ProductsCategoriesView.php", [
			"data" => $data,
			"numPage" => $numPage,
			"subcategories" => $subcategories,
			"brands" => $brands
		]);
	}

	public function detail()
	{
		$this->layoutPath = "LayoutTrangChu.php";
		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;

		$record = $this->modelGetRecord($id);
		$comments = $this->modelGetComments($id);

		$this->loadView("ProductsDetailView.php", [
			"record" => $record,
			"comments" => $comments
		]);
	}

	public function rating()
	{
		$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
		$star = isset($_GET["star"]) ? (int)$_GET["star"] : 0;

		$conn = Connection::getInstance();
		$query = $conn->prepare("INSERT INTO rating SET product_id = :product_id, star = :star");
		$query->execute(["product_id" => $id, "star" => $star]);

		header("Location: index.php?controller=products&action=detail&id=$id");
		exit();
	}

	public function getStar($id, $star)
	{
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT id FROM rating WHERE product_id = $id AND star = $star");
		return $query->rowCount();
	}

	public function ajax()
	{
		$key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT * FROM products WHERE name LIKE :key");
		$query->execute(['key' => "%$key%"]);
		$result = $query->fetchAll(PDO::FETCH_OBJ);

		foreach ($result as $rows) {
			echo "<li><img src='assets/upload/products/{$rows->photo}'><a href='index.php?controller=products&action=detail&id={$rows->id}'>{$rows->name}</a></li>";
		}
	}

	public function addComment()
	{
		$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
		$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
		$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;

		if (isset($_SESSION['customer_id']) && $_SESSION['customer_id'] > 0) {
			$customerId = $_SESSION['customer_id'];

			if ($productId > 0 && $comment !== '') {
				$this->modelAddComment($productId, $comment, $rating, $customerId);
				$_SESSION['toast_message'] = 'Gửi bình luận thành công';
			}

			header("Location: index.php?controller=products&action=detail&id=$productId");
			exit();
		} else {
			header("Location: index.php?controller=account&action=login");
			exit();
		}
	}

	public function getCustomerNameById($customer_id)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT name FROM customers WHERE id = :customer_id");
		$query->execute(['customer_id' => $customer_id]);
		$customer = $query->fetch(PDO::FETCH_OBJ);
		return $customer ? $customer->name : 'Khách vãng lai';
	}
}

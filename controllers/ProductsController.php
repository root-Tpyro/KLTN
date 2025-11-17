<?php
include "models/ProductsModel.php";

class ProductsController extends Controller
{
	use ProductsModel;

	/* ====================== DANH SÁCH DANH MỤC + SẢN PHẨM ====================== */
	public function list()
	{
		$this->layoutPath = "LayoutTrangChu.php";

		$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
		$categoriesPerPage = 2;
		$offset = ($currentPage - 1) * $categoriesPerPage;

		// Lấy danh mục cha (phân trang)
		$categories = $this->modelGetCategoriesPaginated($categoriesPerPage, $offset);

		// Lấy sản phẩm của từng danh mục cha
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

	/* ====================== DANH MỤC CON (+ FILTER BRAND) ====================== */
	public function categories()
	{
		$this->layoutPath = "LayoutTTrong.php";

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

	/* ====================== CHI TIẾT SẢN PHẨM ====================== */
	public function detail()
	{
		$this->layoutPath = "LayoutTTrong.php";

		$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

		$record = $this->modelGetRecord($id);
		if (!$record) {
			// Nếu sản phẩm không tồn tại → chuyển về trang chủ
			header("Location: index.php");
			exit();
		}

		$comments = $this->modelGetComments($id);

		$this->loadView("ProductsDetailView.php", [
			"record" => $record,
			"comments" => $comments
		]);
	}

	/* ====================== AJAX TÌM KIẾM NHANH ====================== */
	public function ajax()
	{
		$key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
		if ($key == "") return;

		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT id, name, photo 
			FROM products 
			WHERE name LIKE :key
			LIMIT 10
		");
		$stmt->execute(['key' => "%$key%"]);
		$result = $stmt->fetchAll(PDO::FETCH_OBJ);

		foreach ($result as $rows) {
			$photo = htmlspecialchars($rows->photo);
			$name = htmlspecialchars($rows->name);
			echo "
				<li>
					<img src='assets/upload/products/$photo'>
					<a href='index.php?controller=products&action=detail&id={$rows->id}'>$name</a>
				</li>
			";
		}
	}

	/* ====================== GỬI BÌNH LUẬN ====================== */
	public function addComment()
	{
		$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
		$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
		$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;

		if (!isset($_SESSION['customer_id']) || $_SESSION['customer_id'] == 0) {
			header("Location: index.php?controller=account&action=login");
			exit();
		}

		$customerId = $_SESSION['customer_id'];

		if ($productId > 0 && $comment !== '') {
			$this->modelAddComment($productId, $comment, $rating, $customerId);
			$_SESSION['toast_message'] = 'Gửi bình luận thành công';
		} else {
			$_SESSION['toast_message'] = 'Nội dung bình luận không hợp lệ';
		}

		header("Location: index.php?controller=products&action=detail&id=$productId");
		exit();
	}

	/* ====================== HỖ TRỢ LẤY TÊN KHÁCH HÀNG ====================== */
	public function getCustomerNameById($customer_id)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT name 
			FROM customers 
			WHERE id = :cid
		");
		$stmt->execute(['cid' => $customer_id]);
		$c = $stmt->fetch(PDO::FETCH_OBJ);

		return $c ? $c->name : 'Khách vãng lai';
	}
}

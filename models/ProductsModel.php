<?php
trait ProductsModel
{
	public function modelTotalCategories()
	{
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT COUNT(*) as total FROM categories WHERE parent_id = 0");
		$result = $query->fetch();
		return $result->total;
	}

	public function modelGetCategoriesPaginated($limit, $offset)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT * FROM categories WHERE parent_id = 0 ORDER BY id DESC LIMIT :limit OFFSET :offset");
		$query->bindParam(':limit', $limit, PDO::PARAM_INT);
		$query->bindParam(':offset', $offset, PDO::PARAM_INT);
		$query->execute();
		return $query->fetchAll();
	}

	public function modelGetProducts($categoryId)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT * FROM products WHERE category_id IN (SELECT id FROM categories WHERE id = :category_id OR parent_id = :category_id) ORDER BY id DESC");
		$query->execute(['category_id' => $categoryId]);
		return $query->fetchAll();
	}

	public function modelRead($recordPerPage)
	{
		$category_id = isset($_GET["category_id"]) && is_numeric($_GET["category_id"]) ? (int)$_GET["category_id"] : 0;
		$subcategory_id = isset($_GET["subcategory_id"]) && is_numeric($_GET["subcategory_id"]) ? (int)$_GET["subcategory_id"] : 0;

		$page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
		$from = $page * $recordPerPage;

		$sqlOrder = " ORDER BY id DESC ";
		$order = isset($_GET["order"]) ? $_GET["order"] : "";
		switch ($order) {
			case "priceAsc":
				$sqlOrder = " ORDER BY price ASC ";
				break;
			case "priceDesc":
				$sqlOrder = " ORDER BY price DESC ";
				break;
			case "nameAsc":
				$sqlOrder = " ORDER BY name ASC ";
				break;
			case "nameDesc":
				$sqlOrder = " ORDER BY name DESC ";
				break;
		}

		$conn = Connection::getInstance();

		if ($subcategory_id > 0) {
			$query = $conn->query("SELECT * FROM products WHERE category_id = $subcategory_id $sqlOrder LIMIT $from, $recordPerPage");
		} else {
			$query = $conn->query("SELECT * FROM products WHERE category_id IN (SELECT id FROM categories WHERE id = $category_id OR parent_id = $category_id) $sqlOrder LIMIT $from, $recordPerPage");
		}

		return $query->fetchAll();
	}

	public function modelTotal()
	{
		$category_id = isset($_GET["category_id"]) && is_numeric($_GET["category_id"]) ? (int)$_GET["category_id"] : 0;
		$subcategory_id = isset($_GET["subcategory_id"]) && is_numeric($_GET["subcategory_id"]) ? (int)$_GET["subcategory_id"] : 0;

		$conn = Connection::getInstance();

		if ($subcategory_id > 0) {
			$query = $conn->query("SELECT id FROM products WHERE category_id = $subcategory_id");
		} else {
			$query = $conn->query("SELECT id FROM products WHERE category_id IN (SELECT id FROM categories WHERE id = $category_id OR parent_id = $category_id)");
		}

		return $query->rowCount();
	}

	public function modelGetRecord($id)
	{
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT * FROM products WHERE id = $id");
		return $query->fetch();
	}

	public function getCategory($category_id)
	{
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT name FROM categories WHERE id = $category_id");
		$record = $query->fetch();
		return $query->rowCount() > 0 ? $record->name : "";
	}

	public function modelAddComment($productId, $comment, $rating, $customerId)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("INSERT INTO comments (product_id, customer_id, comment, rating, created_at) VALUES (:product_id, :customer_id, :comment, :rating, NOW())");
		$query->execute([
			'product_id' => $productId,
			'customer_id' => $customerId,
			'comment' => $comment,
			'rating' => $rating
		]);
	}

	public function modelGetComments($productId)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("
			SELECT 
				c.comment, 
				c.rating, 
				c.created_at, 
				c.admin_reply, 
				c.visible,            
				cu.name AS customer_name
			FROM comments c
			LEFT JOIN customers cu ON c.customer_id = cu.id
			WHERE c.product_id = :product_id
			ORDER BY c.created_at DESC
		");
		$query->execute(['product_id' => $productId]);
		return $query->fetchAll(PDO::FETCH_OBJ);
	}

	public function modelGetCustomerName($customerId)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT name FROM customers WHERE id = :customer_id");
		$query->execute(['customer_id' => $customerId]);
		$result = $query->fetch();
		return $result ? $result->name : 'Khách hàng không xác định';
	}

	public function getCommentsByProductId($product_id)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT * FROM comments WHERE product_id = :product_id");
		$query->execute(['product_id' => $product_id]);
		return $query->fetchAll(PDO::FETCH_OBJ);
	}

	public function modelGetBrands($category_id = 0)
	{
		$conn = Connection::getInstance();
		$sql = "SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand <> ''";
		if ($category_id > 0) {
			$sql .= " AND category_id IN (SELECT id FROM categories WHERE id = $category_id OR parent_id = $category_id)";
		}
		$query = $conn->query($sql);
		return $query->fetchAll(PDO::FETCH_OBJ);
	}

	public function modelGetSubCategories($category_id)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT id, name 
			FROM categories 
			WHERE parent_id = :cid OR id = :cid
			ORDER BY id ASC
		");
		$stmt->execute(['cid' => $category_id]);
		return $stmt->fetchAll(PDO::FETCH_OBJ);
	}
}

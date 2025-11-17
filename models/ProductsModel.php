<?php
trait ProductsModel
{
	/* ====================== CATEGORY ====================== */

	public function modelTotalCategories()
	{
		$conn = Connection::getInstance();
		$stmt = $conn->query("
			SELECT COUNT(*) 
			FROM categories 
			WHERE parent_id = 0
		");
		return $stmt->fetchColumn();
	}

	public function modelGetCategoriesPaginated($limit, $offset)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT * 
			FROM categories 
			WHERE parent_id = 0
			ORDER BY id DESC
			LIMIT :limit OFFSET :offset
		");

		$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
		$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
		$stmt->execute();

		return $stmt->fetchAll(PDO::FETCH_OBJ);
	}

	/* ====================== PRODUCT LIST ====================== */

	public function modelGetProducts($categoryId)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT 
				p.*, 
				b.name AS brand_name
			FROM products p
			LEFT JOIN brands b ON p.brand_id = b.id
			WHERE p.category_id IN (
				SELECT id 
				FROM categories 
				WHERE id = :cid OR parent_id = :cid
			)
			ORDER BY p.id DESC
		");

		$stmt->execute(['cid' => $categoryId]);
		return $stmt->fetchAll(PDO::FETCH_OBJ);
	}

	/* ====================== PRODUCT LIST (READ / PAGINATION) ====================== */

	public function modelRead($recordPerPage)
	{
		$category_id    = isset($_GET["category_id"]) ? (int)$_GET["category_id"] : 0;
		$subcategory_id = isset($_GET["subcategory_id"]) ? (int)$_GET["subcategory_id"] : 0;

		$page  = (isset($_GET["page"]) && $_GET["page"] > 0) ? ($_GET["page"] - 1) : 0;
		$from  = $page * $recordPerPage;

		// Order
		$order = " ORDER BY p.id DESC ";
		if (isset($_GET["order"])) {
			switch ($_GET["order"]) {
				case "priceAsc":  $order = " ORDER BY p.price ASC "; break;
				case "priceDesc": $order = " ORDER BY p.price DESC "; break;
				case "nameAsc":   $order = " ORDER BY p.name ASC "; break;
				case "nameDesc":  $order = " ORDER BY p.name DESC "; break;
			}
		}

		$conn = Connection::getInstance();

		if ($subcategory_id > 0) {
			// Lọc theo subcategory
			$sql = "
				SELECT 
					p.*, 
					b.name AS brand_name
				FROM products p
				LEFT JOIN brands b ON p.brand_id = b.id
				WHERE p.category_id = :sid
				$order
				LIMIT :from, :limit
			";
			$stmt = $conn->prepare($sql);
			$stmt->bindValue(':sid', $subcategory_id, PDO::PARAM_INT);

		} else {
			// Lọc theo category cha
			$sql = "
				SELECT 
					p.*, 
					b.name AS brand_name
				FROM products p
				LEFT JOIN brands b ON p.brand_id = b.id
				WHERE p.category_id IN (
					SELECT id 
					FROM categories 
					WHERE id = :cid OR parent_id = :cid
				)
				$order
				LIMIT :from, :limit
			";
			$stmt = $conn->prepare($sql);
			$stmt->bindValue(':cid', $category_id, PDO::PARAM_INT);
		}

		$stmt->bindValue(':from', $from, PDO::PARAM_INT);
		$stmt->bindValue(':limit', $recordPerPage, PDO::PARAM_INT);
		$stmt->execute();

		return $stmt->fetchAll(PDO::FETCH_OBJ);
	}

	public function modelTotal()
	{
		$category_id    = isset($_GET["category_id"]) ? (int)$_GET["category_id"] : 0;
		$subcategory_id = isset($_GET["subcategory_id"]) ? (int)$_GET["subcategory_id"] : 0;

		$conn = Connection::getInstance();

		if ($subcategory_id > 0) {
			$stmt = $conn->prepare("
				SELECT COUNT(*)
				FROM products 
				WHERE category_id = :sid
			");
			$stmt->execute(['sid' => $subcategory_id]);

		} else {
			$stmt = $conn->prepare("
				SELECT COUNT(*)
				FROM products 
				WHERE category_id IN (
					SELECT id FROM categories 
					WHERE id = :cid OR parent_id = :cid
				)
			");
			$stmt->execute(['cid' => $category_id]);
		}

		return $stmt->fetchColumn();
	}

	/* ====================== SINGLE PRODUCT ====================== */

	public function modelGetRecord($id)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT 
				p.*, 
				b.name AS brand_name
			FROM products p
			LEFT JOIN brands b ON p.brand_id = b.id
			WHERE p.id = :id
		");
		$stmt->execute(['id' => $id]);
		return $stmt->fetch(PDO::FETCH_OBJ);
	}

	public function getCategory($category_id)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("SELECT name FROM categories WHERE id = :id");
		$stmt->execute(['id' => $category_id]);
		$row = $stmt->fetch(PDO::FETCH_OBJ);

		return $row ? $row->name : "";
	}

	/* ====================== COMMENTS ====================== */

	public function modelAddComment($productId, $comment, $rating, $customerId)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			INSERT INTO comments (product_id, customer_id, comment, rating, created_at)
			VALUES (:product_id, :customer_id, :comment, :rating, NOW())
		");
		$stmt->execute([
			'product_id'  => $productId,
			'customer_id' => $customerId,
			'comment'     => $comment,
			'rating'      => $rating
		]);
	}

	public function modelGetComments($productId)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT 
				c.comment,
				c.rating,
				c.created_at,
				c.admin_reply,
				IFNULL(cu.name, 'Khách hàng') AS customer_name
			FROM comments c
			LEFT JOIN customers cu ON c.customer_id = cu.id
			WHERE c.product_id = :pid
			ORDER BY c.created_at DESC
		");
		$stmt->execute(['pid' => $productId]);
		return $stmt->fetchAll(PDO::FETCH_OBJ);
	}

	public function modelGetRating($product_id)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT 
				COALESCE(AVG(rating), 0) AS avg_rating,
				COUNT(*) AS total_reviews
			FROM comments
			WHERE product_id = :pid
		");
		$stmt->execute(['pid' => $product_id]);
		return $stmt->fetch(PDO::FETCH_OBJ);
	}

	/* ====================== SOLD COUNT ====================== */

	public function modelGetSold($product_id)
	{
		$conn = Connection::getInstance();
		$stmt = $conn->prepare("
			SELECT sold 
			FROM products 
			WHERE id = :id
		");
		$stmt->execute(['id' => $product_id]);
		$row = $stmt->fetch(PDO::FETCH_OBJ);
		return $row ? (int)$row->sold : 0;
	}

	/* ====================== BRAND FILTER ====================== */

	public function modelGetBrands($category_id = 0)
	{
		$conn = Connection::getInstance();

		$sql = "
			SELECT DISTINCT b.id, b.name
			FROM products p
			INNER JOIN brands b ON p.brand_id = b.id
			WHERE p.brand_id IS NOT NULL
		";

		if ($category_id > 0) {
			$sql .= "
				AND p.category_id IN (
					SELECT id FROM categories 
					WHERE id = :cid OR parent_id = :cid
				)
			";

			$stmt = $conn->prepare($sql);
			$stmt->execute(['cid' => $category_id]);
		} else {
			$stmt = $conn->query($sql);
		}

		return $stmt->fetchAll(PDO::FETCH_OBJ);
	}

	/* ====================== SUB CATEGORY FILTER ====================== */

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

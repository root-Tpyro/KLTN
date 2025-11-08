<?php
trait HomeModel
{
    // === Lấy sản phẩm nổi bật ===
    public function modelHotProducts()
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM products WHERE hot = 1 ORDER BY id DESC");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // === Lấy danh mục hiển thị ở trang chủ ===
    public function modelGetCategories()
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT * FROM categories 
            WHERE id IN (41, 42, 43)
            ORDER BY FIELD(id, 42, 43, 41)
        ");
        $query->execute();
        return $query->fetchAll();
    }


    // === Lấy sản phẩm theo danh mục (bao gồm danh mục con) ===
    public function modelGetProducts($category_id)
    {
        $conn = Connection::getInstance();

        // Nếu là danh mục nước hoa (41) → hiển thị toàn bộ sản phẩm
        if ($category_id == 41) {
            $query = $conn->prepare("
					SELECT * FROM products 
					WHERE category_id IN (
						SELECT id FROM categories WHERE id = 41 OR parent_id = 41
					)
					ORDER BY id DESC
				");
        } else {
            // Danh mục khác chỉ lấy tối đa 6 sản phẩm
            $query = $conn->prepare("
					SELECT * FROM products 
					WHERE category_id IN (
						SELECT id FROM categories WHERE id = :category_id OR parent_id = :category_id
					)
					ORDER BY id DESC
					LIMIT 10
				");
            $query->execute([':category_id' => $category_id]);
            return $query->fetchAll();
        }

        $query->execute();
        return $query->fetchAll();
    }

    // === Lấy sản phẩm giới hạn theo danh mục ===
    public function modelGetProductsLimit($category_id, $limit = 6)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT * 
            FROM products 
            WHERE category_id IN (
                SELECT id FROM categories 
                WHERE id = :category_id OR parent_id = :category_id
            )
            ORDER BY id DESC
            LIMIT :limit
        ");
        $query->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // === Lấy tin tức nổi bật ===
    public function modelGetHotNews()
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM news WHERE hot = 1 ORDER BY id DESC");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // === Lấy doanh thu 15 ngày gần nhất ===
    public function modelRevenueLast15Days()
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT 
                DATE(o.create_at) AS order_date,
                SUM(od.price * od.number) AS revenue
            FROM orders o
            JOIN orderdetails od ON o.id = od.order_id
            WHERE o.status = 0 
              AND o.create_at >= DATE_SUB(CURDATE(), INTERVAL 15 DAY)
            GROUP BY DATE(o.create_at)
            ORDER BY DATE(o.create_at)
        ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // === Tổng doanh thu toàn thời gian (tuỳ chọn) ===
    public function modelTotalRevenue()
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT SUM(od.price * od.number) AS total_revenue
            FROM orders o
            JOIN orderdetails od ON o.id = od.order_id
            WHERE o.status = 0
        ");
        $query->execute();
        return $query->fetchColumn();
    }
}

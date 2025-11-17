<?php
trait HomeModel
{
    // === Lấy rating trung bình + số review ===
    public function modelGetRating($product_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT 
                COALESCE(AVG(rating), 0) AS avg_rating,
                COUNT(*) AS total_reviews
            FROM comments
            WHERE product_id = :product_id AND visible = 1
        ");
        $query->execute([':product_id' => $product_id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // === Lấy sản phẩm nổi bật ===
    public function modelHotProducts()
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT 
                p.*,
                b.name AS brand_name,

                (SELECT COALESCE(AVG(rating),0)
                 FROM comments 
                 WHERE product_id = p.id AND visible = 1) AS avg_rating,

                (SELECT COALESCE(SUM(number),0)
                 FROM orderdetails
                 WHERE product_id = p.id) AS total_sold

            FROM products p
            LEFT JOIN brands b ON p.brand_id = b.id
            WHERE p.hot = 1
            ORDER BY p.id DESC
        ");

        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }


    // === Lấy danh mục hiển thị trang chủ ===
    public function modelGetCategories()
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT * FROM categories 
            WHERE id IN (41, 42, 43)
            ORDER BY FIELD(id, 42, 43, 41)
        ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }


    // === Lấy sản phẩm theo danh mục (mọi danh mục con) ===
    public function modelGetProducts($category_id)
    {
        $conn = Connection::getInstance();

        $sql = "
            SELECT 
                p.*,
                b.name AS brand_name,

                (SELECT COALESCE(AVG(rating),0)
                 FROM comments 
                 WHERE product_id = p.id AND visible = 1) AS avg_rating,

                (SELECT COALESCE(SUM(number),0)
                 FROM orderdetails 
                 WHERE product_id = p.id) AS total_sold

            FROM products p
            LEFT JOIN brands b ON p.brand_id = b.id
        ";

        // Danh mục nước hoa → lấy hết
        if ($category_id == 41) {
            $sql .= "
                WHERE p.category_id IN (
                    SELECT id FROM categories WHERE id = 41 OR parent_id = 41
                )
                ORDER BY p.id DESC
            ";

            $query = $conn->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        }

        // Các danh mục khác → giới hạn 10 sản phẩm
        $sql .= "
            WHERE p.category_id IN (
                SELECT id FROM categories 
                WHERE id = :category_id OR parent_id = :category_id
            )
            ORDER BY p.id DESC
            LIMIT 10
        ";

        $query = $conn->prepare($sql);
        $query->execute([
            ':category_id' => $category_id
        ]);

        return $query->fetchAll(PDO::FETCH_OBJ);
    }


    // === Lấy sản phẩm giới hạn theo số lượng (mặc định 6) ===
    public function modelGetProductsLimit($category_id, $limit = 6)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT 
                p.*,
                b.name AS brand_name,

                (SELECT COALESCE(AVG(rating),0)
                 FROM comments 
                 WHERE product_id = p.id AND visible = 1) AS avg_rating,

                (SELECT COALESCE(SUM(number),0)
                 FROM orderdetails 
                 WHERE product_id = p.id) AS total_sold

            FROM products p
            LEFT JOIN brands b ON p.brand_id = b.id
            WHERE p.category_id IN (
                SELECT id FROM categories
                WHERE id = :category_id OR parent_id = :category_id
            )
            ORDER BY p.id DESC
            LIMIT :limit
        ");

        $query->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_OBJ);
    }


    // === Tin tức nổi bật ===
    public function modelGetHotNews()
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT * FROM news 
            WHERE hot = 1 
            ORDER BY id DESC
        ");

        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }


    // === Doanh thu 15 ngày gần nhất ===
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


    // === Tổng doanh thu ===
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
?>

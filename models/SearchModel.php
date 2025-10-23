<?php
trait SearchModel
{
    // Lấy danh sách sản phẩm theo tên (có phân trang)
    public function modelRead($recordPerPage)
    {
        // Xác định trang hiện tại (mặc định = 1)
        $page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;

        // Lấy từ khóa tìm kiếm (nếu có)
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        // Kết nối CSDL
        $conn = Connection::getInstance();

        // Nếu có từ khóa thì tìm kiếm theo tên sản phẩm
        if ($key != "") {
            $query = $conn->prepare("
                SELECT * 
                FROM products 
                WHERE name LIKE :key 
                ORDER BY id DESC 
                LIMIT :from, :recordPerPage
            ");
            $query->bindValue(":key", "%$key%", PDO::PARAM_STR);
        } else {
            // Nếu không có từ khóa => trả về tất cả
            $query = $conn->prepare("
                SELECT * 
                FROM products 
                ORDER BY id DESC 
                LIMIT :from, :recordPerPage
            ");
        }

        $query->bindValue(":from", $from, PDO::PARAM_INT);
        $query->bindValue(":recordPerPage", $recordPerPage, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll();
    }

    // Tính tổng số sản phẩm tìm được theo tên
    public function modelTotal()
    {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        $conn = Connection::getInstance();

        if ($key != "") {
            $query = $conn->prepare("
                SELECT COUNT(id) 
                FROM products 
                WHERE name LIKE :key
            ");
            $query->bindValue(":key", "%$key%", PDO::PARAM_STR);
        } else {
            $query = $conn->prepare("
                SELECT COUNT(id) 
                FROM products
            ");
        }

        $query->execute();
        return $query->fetchColumn();
    }

        public function modelAjaxSearch($key)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT id, name, photo, price
            FROM products
            WHERE name LIKE :key
            ORDER BY id DESC
            LIMIT 10
        ");
        $query->bindValue(":key", "%$key%", PDO::PARAM_STR);
        $query->execute();
        return $query->fetchAll();
    }
}

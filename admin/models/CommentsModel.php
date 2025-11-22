<?php

trait CommentsModel
{
    // 📄 Đọc danh sách bình luận có phân trang
    public function modelRead()
    {
        $recordPerPage = 25;
        $page = isset($_GET["page"]) && $_GET["page"] > 0 ? (int)$_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;
        $conn = Connection::getInstance();

        // Nếu có tìm kiếm theo từ khóa
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        $sql = "
            SELECT comments.*, 
                   customers.name AS customer_name, 
                   products.name AS product_name 
            FROM comments
            JOIN customers ON comments.customer_id = customers.id
            JOIN products ON comments.product_id = products.id
        ";

        if ($key !== "") {
            $sql .= " WHERE products.name LIKE :key OR customers.name LIKE :key ";
        }

        $sql .= " ORDER BY comments.id DESC LIMIT :from, :recordPerPage";

        $query = $conn->prepare($sql);

        if ($key !== "") {
            $query->bindValue(":key", "%$key%", PDO::PARAM_STR);
        }
        $query->bindValue(":from", (int)$from, PDO::PARAM_INT);
        $query->bindValue(":recordPerPage", (int)$recordPerPage, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // 🔢 Tính tổng số trang
    public function modelTotalPage()
    {
        $recordPerPage = 25;
        $conn = Connection::getInstance();

        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        $sql = "
            SELECT COUNT(comments.id) AS total
            FROM comments
            JOIN customers ON comments.customer_id = customers.id
            JOIN products ON comments.product_id = products.id
        ";

        if ($key !== "") {
            $sql .= " WHERE products.name LIKE :key OR customers.name LIKE :key ";
            $query = $conn->prepare($sql);
            $query->bindValue(":key", "%$key%", PDO::PARAM_STR);
            $query->execute();
        } else {
            $query = $conn->query($sql);
        }

        $result = $query->fetch(PDO::FETCH_OBJ);
        $total = $result ? $result->total : 0;
        return ceil($total / $recordPerPage);
    }

    // 💬 Cập nhật phản hồi của admin
    public function updateReply($id, $reply)
    {
        $conn = Connection::getInstance();
        $reply = trim($reply);

        $query = $conn->prepare("
            UPDATE comments 
            SET admin_reply = :reply, updated_at = NOW() 
            WHERE id = :id
        ");
        $query->execute([
            ':reply' => $reply,
            ':id' => $id
        ]);
    }

    // 🔍 Lấy chi tiết 1 bình luận (cập nhật nâng cao)
    public function getComment($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT comments.*, 
                   customers.name AS customer_name, 
                   products.name AS product_name,
                   products.photo,
                   products.category_id,
                   categories.name AS category_name,
                   (SELECT COUNT(*) FROM comments c2 WHERE c2.product_id = comments.product_id) AS total_comments
            FROM comments
            JOIN customers ON comments.customer_id = customers.id
            JOIN products ON comments.product_id = products.id
            LEFT JOIN categories ON products.category_id = categories.id
            WHERE comments.id = :id
        ");
        $query->execute([':id' => $id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // 🚫 Ẩn bình luận
    public function modelHideComment($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("UPDATE comments SET visible = 0 WHERE id = :id");
        $query->execute([":id" => $id]);
    }

    // ✅ Hiển thị bình luận
    public function modelShowComment($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("UPDATE comments SET visible = 1 WHERE id = :id");
        $query->execute([":id" => $id]);
    }
}

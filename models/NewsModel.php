<?php 
trait NewsModel {

    // Lấy danh sách tin tức có phân trang
    public function modelRead($recordPerPage){
        $page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 
                ? $_GET["page"] - 1 
                : 0;

        $from = $page * $recordPerPage;

        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
            SELECT *
            FROM news
            ORDER BY id DESC
            LIMIT :from, :recordPerPage
        ");

        $stmt->bindValue(":from", $from, PDO::PARAM_INT);
        $stmt->bindValue(":recordPerPage", $recordPerPage, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Tổng số bản ghi
    public function modelTotal(){
        $conn = Connection::getInstance();
        $stmt = $conn->query("SELECT COUNT(*) FROM news");
        return $stmt->fetchColumn();
    }

    // Lấy một bản ghi theo id
    public function modelGetRecord($id){
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
            SELECT *
            FROM news
            WHERE id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy tin nổi bật (hot = 1)
    public function modelHotNews(){
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
            SELECT *
            FROM news
            WHERE hot = 1
            ORDER BY id DESC
            LIMIT 6
        ");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
?>

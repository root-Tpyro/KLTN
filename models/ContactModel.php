<?php 
trait ContactModel {

    // Lưu dữ liệu liên hệ vào database
    public function modelSendContact($name, $email, $phone, $message)
    {
        $conn = Connection::getInstance();

        $stmt = $conn->prepare("
            INSERT INTO contacts (name, email, phone, message, created_at)
            VALUES (:name, :email, :phone, :message, NOW())
        ");

        $stmt->bindValue(":name", $name, PDO::PARAM_STR);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->bindValue(":phone", $phone, PDO::PARAM_STR);
        $stmt->bindValue(":message", $message, PDO::PARAM_STR);

        return $stmt->execute();
    }

    // Lấy danh sách contact (dùng cho Admin nếu cần)
    public function modelGetContacts()
    {
        $conn = Connection::getInstance();
        $stmt = $conn->query("
            SELECT * FROM contacts
            ORDER BY id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy một liên hệ theo ID (admin view)
    public function modelGetContact($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
            SELECT * FROM contacts WHERE id = :id
        ");
        $stmt->execute([":id" => $id]);

        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
?>

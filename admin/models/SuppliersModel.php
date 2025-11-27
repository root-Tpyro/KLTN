<?php
trait SuppliersModel
{
    // Lấy tổng số bản ghi
    public function modelTotalRecord()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT id FROM suppliers");
        return $query->rowCount();
    }

    // Lấy dữ liệu có phân trang
    public function modelRead($recordPerPage)
    {
        $page = isset($_GET["p"]) && $_GET["p"] > 0 ? ($_GET["p"] - 1) : 0;
        $from = $page * $recordPerPage;
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT * FROM suppliers ORDER BY id DESC LIMIT $from, $recordPerPage");
        return $query->fetchAll();
    }

    // Thêm mới nhà cung cấp
    public function modelCreate()
    {
        $supplier_name = $_POST["supplier_name"] ?? "";
        $phone         = $_POST["phone"] ?? "";
        $email         = $_POST["email"] ?? "";
        $status        = isset($_POST["status"]) ? 1 : 0;

        // Xử lý upload logo
        $logo = "";
        if(isset($_FILES["logo"]) && $_FILES["logo"]["error"] == 0){
            $dir = "../assets/upload/suppliers/";
            if(!file_exists($dir)) mkdir($dir, 0777, true);
            $logo = time() . "_" . $_FILES["logo"]["name"];
            move_uploaded_file($_FILES["logo"]["tmp_name"], $dir.$logo);
        }

        $conn = Connection::getInstance();
        $query = $conn->prepare("
            INSERT INTO suppliers(supplier_name, phone, email, status, logo)
            VALUES(:supplier_name, :phone, :email, :status, :logo)
        ");
        $query->execute([
            "supplier_name" => $supplier_name,
            "phone"         => $phone,
            "email"         => $email,
            "status"        => $status,
            "logo"          => $logo
        ]);
    }

    // Lấy 1 bản ghi theo id
    public function modelGetRecord($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM suppliers WHERE id = :id");
        $query->execute(["id" => $id]);
        return $query->fetch();
    }

    // Cập nhật thông tin nhà cung cấp
    public function modelUpdate($id)
    {
        $supplier_name = $_POST["supplier_name"] ?? "";
        $phone         = $_POST["phone"] ?? "";
        $email         = $_POST["email"] ?? "";
        $status        = isset($_POST["status"]) ? 1 : 0;

        $record = $this->modelGetRecord($id);

        // Xử lý upload logo mới
        $logo = $record->logo; // giữ logo cũ
        if(isset($_FILES["logo"]) && $_FILES["logo"]["error"] == 0){
            $dir = "../assets/upload/suppliers/";
            if(!file_exists($dir)) mkdir($dir, 0777, true);
            $logo = time() . "_" . $_FILES["logo"]["name"];
            move_uploaded_file($_FILES["logo"]["tmp_name"], $dir.$logo);

            // Xóa logo cũ nếu có
            if(!empty($record->logo) && file_exists($dir.$record->logo)){
                unlink($dir.$record->logo);
            }
        }

        $conn = Connection::getInstance();
        $query = $conn->prepare("
            UPDATE suppliers 
            SET supplier_name = :supplier_name, 
                phone = :phone, 
                email = :email, 
                status = :status,
                logo = :logo
            WHERE id = :id
        ");
        $query->execute([
            "supplier_name" => $supplier_name,
            "phone"         => $phone,
            "email"         => $email,
            "status"        => $status,
            "logo"          => $logo,
            "id"            => $id
        ]);
    }

    // Xóa nhà cung cấp
    public function modelDelete($id)
    {
        $record = $this->modelGetRecord($id);
        $dir = "../assets/upload/suppliers/";

        // Xóa file logo cũ nếu tồn tại
        if(!empty($record->logo) && file_exists($dir.$record->logo)){
            unlink($dir.$record->logo);
        }

        $conn = Connection::getInstance();
        $query = $conn->prepare("DELETE FROM suppliers WHERE id = :id");
        $query->execute(["id" => $id]);
    }
}
?>

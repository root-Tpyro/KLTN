<?php
trait BrandsModel
{
    // Đếm tổng số bản ghi (phục vụ phân trang)
    public function modelTotal()
    {
        $conn = Connection::getInstance();
        // Lấy từ khóa tìm kiếm (nếu có)
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        // Nếu có từ khóa thì thêm điều kiện tìm kiếm
        $query = $key != ""
            ? $conn->query("SELECT id FROM brands WHERE name LIKE '%$key%' OR country LIKE '%$key%' OR email LIKE '%$key%'")
            : $conn->query("SELECT id FROM brands");

        return $query->rowCount();
    }

    // Đọc dữ liệu có phân trang + tìm kiếm
    public function modelRead($recordPerPage)
    {
        $conn = Connection::getInstance();

        // Xác định trang hiện tại
        $page = isset($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;

        // Lấy từ khóa tìm kiếm (nếu có)
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        // Câu truy vấn chính
        $sql = "SELECT * FROM brands";
        if ($key != "") {
            $sql .= " WHERE name LIKE '%$key%' OR country LIKE '%$key%' OR email LIKE '%$key%'";
        }
        $sql .= " ORDER BY id DESC LIMIT $from, $recordPerPage";

        // Thực thi truy vấn
        $query = $conn->query($sql);
        return $query->fetchAll();
    }

    // Lấy 1 bản ghi theo id (dùng khi update)
    public function modelGetRecord($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM brands WHERE id = :id");
        $query->execute(["id" => $id]);
        return $query->fetch();
    }

    // Cập nhật bản ghi
    public function modelUpdate($id)
    {
        $conn = Connection::getInstance();
        $name = $_POST["name"];
        $slug = $_POST["slug"];
        $country = $_POST["country"];
        $email = $_POST["email"];
        $website_url = $_POST["website_url"];
        $status = isset($_POST["status"]) ? 1 : 0;
        $featured = isset($_POST["featured"]) ? 1 : 0;
        $order_index = (int)$_POST["order_index"];

        // Xử lý upload logo
        $logo = "";
        if ($_FILES["logo"]["name"] != "") {
            $logo = time() . "_" . $_FILES["logo"]["name"];
            move_uploaded_file($_FILES["logo"]["tmp_name"], "../assets/upload/brands/$logo");

            // Xóa logo cũ (nếu có)
            $old = $this->modelGetRecord($id);
            if ($old && $old->logo != "" && file_exists("../assets/upload/brands/" . $old->logo)) {
                unlink("../assets/upload/brands/" . $old->logo);
            }

            // Cập nhật logo mới
            $query = $conn->prepare("UPDATE brands SET logo=:logo WHERE id=:id");
            $query->execute(["logo" => $logo, "id" => $id]);
        }

        // Cập nhật thông tin khác
        $query = $conn->prepare("UPDATE brands SET name=:name, slug=:slug, country=:country, email=:email, website_url=:website_url, status=:status, featured=:featured, order_index=:order_index WHERE id=:id");
        $query->execute([
            "name" => $name,
            "slug" => $slug,
            "country" => $country,
            "email" => $email,
            "website_url" => $website_url,
            "status" => $status,
            "featured" => $featured,
            "order_index" => $order_index,
            "id" => $id
        ]);
    }

    // Thêm mới bản ghi
    public function modelCreate()
    {
        $conn = Connection::getInstance();
        $name = $_POST["name"];
        $slug = $_POST["slug"];
        $country = $_POST["country"];
        $email = $_POST["email"];
        $website_url = $_POST["website_url"];
        $status = isset($_POST["status"]) ? 1 : 0;
        $featured = isset($_POST["featured"]) ? 1 : 0;
        $order_index = (int)$_POST["order_index"];

        $logo = "";
        if ($_FILES["logo"]["name"] != "") {
            $logo = time() . "_" . $_FILES["logo"]["name"];
            move_uploaded_file($_FILES["logo"]["tmp_name"], "../assets/upload/brands/$logo");
        }

        $query = $conn->prepare("INSERT INTO brands(name, slug, country, email, website_url, logo, status, featured, order_index) VALUES(:name, :slug, :country, :email, :website_url, :logo, :status, :featured, :order_index)");
        $query->execute([
            "name" => $name,
            "slug" => $slug,
            "country" => $country,
            "email" => $email,
            "website_url" => $website_url,
            "logo" => $logo,
            "status" => $status,
            "featured" => $featured,
            "order_index" => $order_index
        ]);
    }

    // Xóa bản ghi
    public function modelDelete($id)
    {
        $conn = Connection::getInstance();
        $old = $this->modelGetRecord($id);
        if ($old && $old->logo != "" && file_exists("../assets/upload/brands/" . $old->logo)) {
            unlink("../assets/upload/brands/" . $old->logo);
        }
        $query = $conn->prepare("DELETE FROM brands WHERE id=:id");
        $query->execute(["id" => $id]);
    }
}

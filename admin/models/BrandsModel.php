<?php
trait BrandsModel
{
    // Đếm tổng số bản ghi (phục vụ phân trang + tìm kiếm)
    public function modelTotal()
    {
        $conn = Connection::getInstance();
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        if ($key != "") {
            $query = $conn->prepare("SELECT COUNT(*) FROM brands WHERE name LIKE :key OR country LIKE :key OR email LIKE :key");
            $query->execute([":key" => "%$key%"]);
        } else {
            $query = $conn->query("SELECT COUNT(*) FROM brands");
        }
        return $query->fetchColumn();
    }

    // Đọc dữ liệu có phân trang + tìm kiếm
    public function modelRead($recordPerPage)
    {
        $conn = Connection::getInstance();
        $page = isset($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        if ($key != "") {
            $sql = "SELECT * FROM brands WHERE name LIKE :key OR country LIKE :key OR email LIKE :key ORDER BY id DESC LIMIT $from, $recordPerPage";
            $query = $conn->prepare($sql);
            $query->execute([":key" => "%$key%"]);
        } else {
            $sql = "SELECT * FROM brands ORDER BY id DESC LIMIT $from, $recordPerPage";
            $query = $conn->query($sql);
        }

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy 1 bản ghi theo id
    public function modelGetRecord($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM brands WHERE id = :id");
        $query->execute(["id" => $id]);
        return $query->fetch(PDO::FETCH_OBJ);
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

        // Xử lý upload logo
        $logo = "";
        if (isset($_FILES["logo"]) && $_FILES["logo"]["name"] != "") {
            $logo = time() . "_" . $_FILES["logo"]["name"];
            move_uploaded_file($_FILES["logo"]["tmp_name"], "../assets/upload/brands/$logo");
        }

        $query = $conn->prepare("INSERT INTO brands(name, slug, country, email, website_url, logo) VALUES(:name, :slug, :country, :email, :website_url, :logo)");
        $query->execute([
            "name" => $name,
            "slug" => $slug,
            "country" => $country,
            "email" => $email,
            "website_url" => $website_url,
            "logo" => $logo
        ]);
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

        // Xử lý upload logo mới
        if (isset($_FILES["logo"]) && $_FILES["logo"]["name"] != "") {
            $logo = time() . "_" . $_FILES["logo"]["name"];
            move_uploaded_file($_FILES["logo"]["tmp_name"], "../assets/upload/brands/$logo");

            // Xóa logo cũ
            $old = $this->modelGetRecord($id);
            if ($old && $old->logo != "" && file_exists("../assets/upload/brands/" . $old->logo)) {
                unlink("../assets/upload/brands/" . $old->logo);
            }

            // Cập nhật logo mới
            $query = $conn->prepare("UPDATE brands SET logo=:logo WHERE id=:id");
            $query->execute(["logo" => $logo, "id" => $id]);
        }

        // Cập nhật các thông tin khác
        $query = $conn->prepare("UPDATE brands SET name=:name, slug=:slug, country=:country, email=:email, website_url=:website_url WHERE id=:id");
        $query->execute([
            "name" => $name,
            "slug" => $slug,
            "country" => $country,
            "email" => $email,
            "website_url" => $website_url,
            "id" => $id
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

<?php 
trait ProductsModel{

    // =====================================
    // READ + PAGINATION
    // =====================================
    public function modelRead($recordPerPage){			
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;

        $conn = Connection::getInstance();

        if($key != ""){
            $query = $conn->prepare("select * from products where name like :key order by id desc limit $from, $recordPerPage");
            $query->execute([":key" => "%$key%"]);
        } else {
            $query = $conn->query("select * from products order by id desc limit $from, $recordPerPage");
        }

        return $query->fetchAll();
    }

    public function modelTotal(){
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $conn = Connection::getInstance();

        if($key != ""){
            $query = $conn->prepare("select id from products where name like :key");
            $query->execute([":key" => "%$key%"]);
        } else {
            $query = $conn->query("select id from products");
        }
        return $query->rowCount();
    }

    // =====================================
    // GET 1 RECORD
    // =====================================
    public function modelGetRecord($id){
        $conn = Connection::getInstance();
        $query = $conn->query("select * from products where id=$id");
        return $query->fetch();
    }

    // =====================================
    // CATEGORIES
    // =====================================
    public function getCategory($category_id){
        $conn = Connection::getInstance();
        $query = $conn->query("select name from categories where id=$category_id");
        $record = $query->fetch();
        return $query->rowCount() > 0 ? $record->name : "";
    }

    public function modelListCategories(){
        $conn = Connection::getInstance();
        $query = $conn->query("select id,name from categories where parent_id = 0 order by id desc");
        return $query->fetchAll();
    }

    public function modelListCategoriesSub($id){
        $conn = Connection::getInstance();
        $query = $conn->query("select id,name from categories where parent_id = $id order by id desc");
        return $query->fetchAll();
    }

    // =====================================
    // BRANDS
    // =====================================
    public function modelListBrands(){
        $conn = Connection::getInstance();
        $query = $conn->query("select id, name from brands order by name asc");
        return $query->fetchAll();
    }

    public function getBrand($brand_id){
        $conn = Connection::getInstance();
        $query = $conn->query("select name from brands where id=$brand_id");
        $record = $query->fetch();
        return $query->rowCount() > 0 ? $record->name : "";
    }

    // =====================================
    // SUPPLIERS
    // =====================================
    public function modelListSuppliers(){
        $conn = Connection::getInstance();
        $query = $conn->query("select id, supplier_name from suppliers order by supplier_name asc");
        return $query->fetchAll();
    }

    // Lấy 1 nhà cung cấp của sản phẩm
    public function modelGetSupplierByProduct($product_id){
        $conn = Connection::getInstance();
        $query = $conn->query("select supplier_id from supplier_products where product_id=$product_id limit 1");
        $record = $query->fetch();
        return $record ? $record->supplier_id : 0;
    }

    // =====================================
    // CREATE PRODUCT
    // =====================================
    public function modelCreate(){
        $conn = Connection::getInstance();

        $name = $_POST["name"];
        $description = $_POST["description"];
        $content = $_POST["content"];
        $hot = isset($_POST["hot"]) ? 1 : 0;
        $price = $_POST["price"];
        $import_price = isset($_POST["import_price"]) && $_POST["import_price"] !== "" ? $_POST["import_price"] : null;
        $discount = $_POST["discount"];
        $category_id = $_POST["category_id"];
        $brand_id = $_POST["brand_id"];
        $photo = "";

        if($_FILES["photo"]["name"] != ""){
            $photo = time()."_".$_FILES["photo"]["name"];
            move_uploaded_file($_FILES["photo"]["tmp_name"],"../assets/upload/products/$photo");
        }

        $query = $conn->prepare("
            insert into products set 
                name=:_name,
                description=:_description,
                content=:_content,
                hot=:_hot,
                photo=:_photo,
                price=:_price,
                import_price=:_import_price, 
                discount=:_discount,
                category_id=:_category_id,
                brand_id=:_brand_id
        ");

        $query->execute([
            ":_name"=>$name,
            ":_description"=>$description,
            ":_content"=>$content,
            ":_hot"=>$hot,
            ":_photo"=>$photo,
            ":_price"=>$price,
            ":_import_price"=>$import_price, 
            ":_discount"=>$discount,
            ":_category_id"=>$category_id,
            ":_brand_id"=>$brand_id
        ]);

        $product_id = $conn->lastInsertId();

        // Lưu 1 nhà cung cấp
        if(isset($_POST["supplier_id"]) && $_POST["supplier_id"] != ""){
            $sup_id = $_POST["supplier_id"];
            $conn->query("insert into supplier_products set supplier_id=$sup_id, product_id=$product_id");
        }
    }

    // =====================================
    // UPDATE PRODUCT
    // =====================================
    public function modelUpdate($id){
        $conn = Connection::getInstance();

        $name = $_POST["name"];
        $description = $_POST["description"];
        $content = $_POST["content"];
        $hot = isset($_POST["hot"])?1:0;
        $price = $_POST["price"];
        $import_price = isset($_POST["import_price"]) && $_POST["import_price"] !== "" ? $_POST["import_price"] : null;
        $discount = $_POST["discount"];
        $category_id = $_POST["category_id"];
        $brand_id = $_POST["brand_id"];

        $query = $conn->prepare("
            update products set 
                name=:_name,
                description=:_description,
                content=:_content,
                hot=:_hot,
                price=:_price,
                import_price=:_import_price,   
                discount=:_discount,
                category_id=:_category_id,
                brand_id=:_brand_id
            where id=:_id
        ");

        $query->execute([
            ":_name"=>$name,
            ":_description"=>$description,
            ":_content"=>$content,
            ":_hot"=>$hot,
            ":_price"=>$price,
            ":_import_price"=>$import_price, 
            ":_discount"=>$discount,
            ":_category_id"=>$category_id,
            ":_brand_id"=>$brand_id,
            ":_id"=>$id
        ]);

        // Update Photo
        if($_FILES["photo"]["name"] != ""){
            $oldQuery = $conn->query("select photo from products where id=$id");
            if($oldQuery->rowCount() > 0){
                $oldPhoto = $oldQuery->fetch();
                if(file_exists("../assets/upload/products/".$oldPhoto->photo)){
                    unlink("../assets/upload/products/".$oldPhoto->photo);
                }
            }
            $photo = time()."_".$_FILES["photo"]["name"];
            move_uploaded_file($_FILES["photo"]["tmp_name"],"../assets/upload/products/$photo");

            $query = $conn->prepare("update products set photo = :_photo where id=:_id");
            $query->execute([":_photo"=>$photo,":_id"=>$id]);
        }

        // Xóa cũ và lưu 1 nhà cung cấp mới
        $conn->query("delete from supplier_products where product_id=$id");
        if(isset($_POST["supplier_id"]) && $_POST["supplier_id"] != ""){
            $sup_id = $_POST["supplier_id"];
            $conn->query("insert into supplier_products set supplier_id=$sup_id, product_id=$id");
        }
    }

    // =====================================
    // DELETE PRODUCT
    // =====================================
    public function modelDelete($id){
        $conn = Connection::getInstance();

        $oldQuery = $conn->query("select photo from products where id=$id");
        if($oldQuery->rowCount() > 0){
            $oldPhoto = $oldQuery->fetch();
            if(file_exists("../assets/upload/products/".$oldPhoto->photo)){
                unlink("../assets/upload/products/".$oldPhoto->photo);
            }
        }

        $conn->query("delete from supplier_products where product_id=$id");
        $conn->query("delete from products where id=$id");
    }

     public function detail() {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int)$_GET["id"] : 0;
        if ($id <= 0) {
            header("Location: index.php?controller=products&action=index&error=invalid_id");
            exit;
        }

        $record = $this->modelGetRecord($id);
        if (!$record) {
            header("Location: index.php?controller=products&action=index&error=not_found");
            exit;
        }

        // Lấy tên danh mục
        $category_name = $this->getCategory($record->category_id);

        $this->loadView("ProductDetailView.php", [
            "record" => $record,
            "category_name" => $category_name
        ]);
    }

}
?>

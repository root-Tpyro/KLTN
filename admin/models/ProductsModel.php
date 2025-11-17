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

    // =====================================
    // BRANDS
    // =====================================
    public function modelListBrands(){
        $conn = Connection::getInstance();
        $query = $conn->query("select id, name from brands order by name asc");
        return $query->fetchAll();
    }

    // =====================================
    // SUPPLIERS (SỬA LỖI NAME)
    // =====================================
    public function modelListSuppliers(){
        $conn = Connection::getInstance();
        $query = $conn->query("select id, supplier_name from suppliers order by supplier_name asc");
        return $query->fetchAll();
    }

    // =====================================
    // GET SUPPLIERS BY PRODUCT (N-N)
    // =====================================
    public function modelGetSuppliersByProduct($product_id){
        $conn = Connection::getInstance();
        $query = $conn->query("select supplier_id from suppliers_products where product_id=$product_id");
        $result = $query->fetchAll();
        $arr = [];
        foreach($result as $row){
            $arr[] = $row->supplier_id;
        }
        return $arr;
    }

    // =====================================
    // UPDATE PRODUCT
    // =====================================
    public function modelUpdate($id){
        $name = $_POST["name"];
        $description = $_POST["description"];
        $content = $_POST["content"];
        $hot = isset($_POST["hot"])?1:0;
        $price = $_POST["price"];
        $discount = $_POST["discount"];
        $category_id = $_POST["category_id"];
        $brand_id = $_POST["brand_id"];

        $conn = Connection::getInstance();

        // UPDATE main product fields
        $query = $conn->prepare("
            update products set 
                name=:_name,
                description=:_description,
                content=:_content,
                hot=:_hot,
                price=:_price,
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
            ":_discount"=>$discount,
            ":_category_id"=>$category_id,
            ":_brand_id"=>$brand_id,
            ":_id"=>$id
        ]);

        // UPDATE Photo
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

        // ================================
        // SUPPLIERS MANY-TO-MANY
        // ================================
        $conn->query("delete from suppliers_products where product_id=$id");

        if(isset($_POST["suppliers"])){
            foreach($_POST["suppliers"] as $sup_id){
                $conn->query("insert into suppliers_products set supplier_id=$sup_id, product_id=$id");
            }
        }
    }

    // =====================================
    // CREATE PRODUCT
    // =====================================
    public function modelCreate(){
        $name = $_POST["name"];
        $description = $_POST["description"];
        $content = $_POST["content"];
        $hot = isset($_POST["hot"])?1:0;
        $price = $_POST["price"];
        $discount = $_POST["discount"];
        $category_id = $_POST["category_id"];
        $brand_id = $_POST["brand_id"];

        $photo = "";
        if($_FILES["photo"]["name"] != ""){
            $photo = time()."_".$_FILES["photo"]["name"];
            move_uploaded_file($_FILES["photo"]["tmp_name"],"../assets/upload/products/$photo");
        }

        $conn = Connection::getInstance();

        $query = $conn->prepare("
            insert into products set 
                name=:_name,
                description=:_description,
                content=:_content,
                hot=:_hot,
                photo=:_photo,
                price=:_price,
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
            ":_discount"=>$discount,
            ":_category_id"=>$category_id,
            ":_brand_id"=>$brand_id
        ]);

        // Lấy ID sản phẩm vừa tạo
        $product_id = $conn->lastInsertId();

        // ================================
        // INSERT SUPPLIERS MANY-TO-MANY
        // ================================
        if(isset($_POST["suppliers"])){
            foreach($_POST["suppliers"] as $sup_id){
                $conn->query("insert into suppliers_products set supplier_id=$sup_id, product_id=$product_id");
            }
        }
    }

    // =====================================
    // DELETE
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

        // Xóa supplier liên kết
        $conn->query("delete from suppliers_products where product_id=$id");

        $conn->query("delete from products where id=$id");
    }

    // CATEGORIES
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

	public function getBrand($brand_id){
		$conn = Connection::getInstance();
		$query = $conn->query("select name from brands where id=$brand_id");
		$record = $query->fetch();
		return $query->rowCount() > 0 ? $record->name : "";
	}
}
?>

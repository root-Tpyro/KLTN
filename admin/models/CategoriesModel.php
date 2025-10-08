<?php 
trait CategoriesModel
{
	//lấy danh sách bản ghi có phân trang
	public function modelRead($recordPerPage){
		// Lấy từ khóa tìm kiếm (nếu có)
		$key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

		// Lấy biến page
		$page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
		$from = $page * $recordPerPage;

		// Kết nối DB
		$conn = Connection::getInstance();

		// Nếu có từ khóa thì tìm tất cả danh mục (cha + con)
		if ($key != "") {
			$query = $conn->prepare("SELECT * FROM categories WHERE name LIKE :_key ORDER BY id DESC LIMIT $from, $recordPerPage");
			$query->execute([":_key" => "%$key%"]);
		} else {
			// Nếu không có từ khóa, chỉ lấy danh mục cha như cũ
			$query = $conn->query("SELECT * FROM categories WHERE parent_id = 0 ORDER BY id DESC LIMIT $from, $recordPerPage");
		}

		return $query->fetchAll();
	}

	//tính tổng số bản ghi
	public function modelTotal(){
		$key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
		$conn = Connection::getInstance();

		if ($key != "") {
			$query = $conn->prepare("SELECT id FROM categories WHERE name LIKE :_key");
			$query->execute([":_key" => "%$key%"]);
		} else {
			$query = $conn->query("SELECT id FROM categories WHERE parent_id = 0");
		}

		return $query->rowCount();
	}


	//lấy một bản ghi
	public function modelGetRecord($id)
	{
		$conn = Connection::getInstance();
		$query = $conn->query("select * from categories where id=$id");
		return $query->fetch();
	}

	//cập nhật bản ghi
	public function modelUpdate($id)
	{
		$name = $_POST["name"];
		$parent_id = $_POST["parent_id"];
		$displayhomepage = isset($_POST["displayhomepage"]) ? 1 : 0;
		$conn = Connection::getInstance();
		$query = $conn->prepare("update categories set name=:_name, parent_id=:_parent_id, displayhomepage=:_displayhomepage where id=:_id");
		$query->execute([":_name"=>$name, ":_parent_id"=>$parent_id, ":_displayhomepage"=>$displayhomepage, ":_id"=>$id]);
	}

	//thêm mới bản ghi
	public function modelCreate()
	{
		$name = $_POST["name"];
		$parent_id = $_POST["parent_id"];
		$displayhomepage = isset($_POST["displayhomepage"]) ? 1 : 0;
		$conn = Connection::getInstance();
		$query = $conn->prepare("insert into categories set name=:_name, parent_id=:_parent_id, displayhomepage=:_displayhomepage");
		$query->execute([":_name"=>$name, ":_parent_id"=>$parent_id, ":_displayhomepage"=>$displayhomepage]);
	}

	//xóa bản ghi
	public function modelDelete($id)
	{
		$conn = Connection::getInstance();
		$conn->query("delete from categories where id=$id");
	}

	//lấy danh sách danh mục cha
	public function modelListCategories($id)
	{
		$conn = Connection::getInstance();
		$query = $conn->query("select * from categories where parent_id=0 and id <> $id order by id desc");
		return $query->fetchAll();
	}

	//lấy danh mục con
	public function modelListCategoriesSub($category_id)
	{
		$conn = Connection::getInstance();
		$query = $conn->query("select * from categories where parent_id=$category_id order by id desc");
		return $query->fetchAll();
	}

	/* ======================
	   PHẦN MỞ RỘNG: TÌM KIẾM DANH MỤC
	   ====================== */

	//đếm tổng số danh mục khi tìm kiếm
	public function modelTotalSearch($key)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("select id from categories where parent_id=0 and name like :_key");
		$query->execute([":_key" => "%$key%"]);
		return $query->rowCount();
	}

	public function modelReadSearch($recordPerPage, $key)
	{
		$page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
		$from = $page * $recordPerPage;
		$conn = Connection::getInstance();
		$query = $conn->prepare("select * from categories where parent_id=0 and name like :_key order by id desc limit $from, $recordPerPage");
		$query->execute([":_key" => "%$key%"]);
		return $query->fetchAll();
	}

}
?>

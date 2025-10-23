<?php 
	trait HeaderModel {
	// load menu cấp 1
	public function modelGetCategories() {
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT * FROM categories WHERE parent_id = 0 ORDER BY id ASC");
		return $query->fetchAll();
	}

	// load menu cấp 2
	public function modelGetCategoriesSub($category_id) {
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT * FROM categories WHERE parent_id = $category_id ORDER BY id ASC");
		return $query->fetchAll();
	}
	}

 ?>
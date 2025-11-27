<?php
// load file model
include "models/ProductsModel.php";

class ProductsController extends Controller
{
	// kế thừa model
	use ProductsModel;

	// --- DANH SÁCH SẢN PHẨM ---
	public function index()
	{
		$this->authentication();
		$this->authorize("view-products");  // kiểm tra quyền xem sản phẩm

		$recordPerPage = 20;
		$numPage = ceil($this->modelTotal() / $recordPerPage);
		$data = $this->modelRead($recordPerPage);
		$key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

		$this->loadView("ProductsView.php", [
			"data" => $data,
			"numPage" => $numPage,
			"key" => $key
		]);
	}

	// --- CẬP NHẬT SẢN PHẨM ---
	public function update()
	{
		$this->authentication();
		$this->authorize("update-products"); // kiểm tra quyền cập nhật

		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
		$action = "index.php?controller=products&action=updatePost&id=$id";
		$record = $this->modelGetRecord($id);

		$this->loadView("ProductsForm.php", [
			"record" => $record,
			"action" => $action
		]);
	}

	public function updatePost()
	{
		$this->authentication();
		$this->authorize("update-products"); // kiểm tra quyền cập nhật

		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
		$this->modelUpdate($id);

		header("location:index.php?controller=products");
	}

	// --- THÊM SẢN PHẨM ---
	public function create()
	{
		$this->authentication();
		$this->authorize("create-products"); // kiểm tra quyền thêm sản phẩm

		$action = "index.php?controller=products&action=createPost";
		$this->loadView("ProductsForm.php", ["action" => $action]);
	}

	public function createPost()
	{
		$this->authentication();
		$this->authorize("create-products"); // kiểm tra quyền thêm

		$this->modelCreate();

		header("location:index.php?controller=products");
	}

	// --- XÓA SẢN PHẨM ---
	public function delete()
	{
		$this->authentication();
		$this->authorize("delete-products"); // kiểm tra quyền xóa

		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
		$this->modelDelete($id);

		header("location:index.php?controller=products");
	}
}

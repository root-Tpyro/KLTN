<?php
// load file model
include "models/UsersModel.php";

class UsersController extends Controller
{
	use UsersModel;

	// Danh sách user
	public function index()
	{
		$this->authentication();              // Bắt buộc đăng nhập
		$this->authorize("view-users");       // ✅ Phải có quyền xem

		$recordPerPage = 10;
		$numPage = ceil($this->modelTotal() / $recordPerPage);
		$data = $this->modelRead($recordPerPage);
		$this->loadView("UsersView.php", ["data" => $data, "numPage" => $numPage]);
	}

	// Form cập nhật
	public function update()
	{
		$this->authentication();
		$this->authorize("update-users");     // ✅ Phải có quyền sửa

		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
		$action = "index.php?controller=users&action=updatePost&id=$id";
		$record = $this->modelGetRecord($id);
		$roles = $this->modelGetRoles();
		$this->loadView("UsersForm.php", [
			"record" => $record,
			"action" => $action,
			"roles" => $roles
		]);
	}

	// Cập nhật POST
	public function updatePost()
	{
		$this->authentication();
		$this->authorize("update-users");

		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
		$this->modelUpdate($id);
		header("location:index.php?controller=users");
	}

	// Form thêm
	public function create()
	{
		$this->authentication();
		$this->authorize("create-users");     // ✅ Phải có quyền thêm

		$action = "index.php?controller=users&action=createPost";
		$roles = $this->modelGetRoles();
		$this->loadView("UsersForm.php", ["action" => $action, "roles" => $roles]);
	}

	// Thêm POST
	public function createPost()
	{
		$this->authentication();
		$this->authorize("create-users");

		$this->modelCreate();
		header("location:index.php?controller=users");
	}

	// Xóa user
	public function delete()
	{
		$this->authentication();
		$this->authorize("delete-users");     // ✅ Phải có quyền xóa

		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
		$this->modelDelete($id);
		header("location:index.php?controller=users");
	}
	// Kích hoạt user
	public function activate()
	{
		$this->authentication();
		$this->authorize("update-users");
		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
		$this->activateUser($id);
		header("location:index.php?controller=users");
	}

	// Vô hiệu hóa user
	public function deactivate()
	{
		$this->authentication();
		$this->authorize("update-users");
		$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
		$this->deactivateUser($id);
		header("location:index.php?controller=users");
	}
}

<?php
class Controller
{
	//bien luu noi dung cua file doc vao
	public $view = NULL;
	//bien luu duong dan file layout
	public $layoutPath = NULL;
	//ham load file de hien thi len trang
	public function loadView($fileName, $data = NULL)
	{
		if (file_exists("views/$fileName")) {
			if ($data != NULL)
				extract($data);
			//doc noi dung cua $fileName de nem du lieu vao bien $this->view
			ob_start();
			include "views/$fileName";
			$this->view = ob_get_contents();
			ob_get_clean();
		}
		//neu gia tri cua bien $this->layoutPath khong rong thi load file nay ra
		if ($this->layoutPath != NULL)
			include "views/$this->layoutPath";
		else
			echo $this->view;
	}
	//xac thuc viec dang nhap
	public function authentication()
	{
		if (isset($_SESSION["email"]) == false)
			header("location:index.php?controller=login");
	}
	// Kiểm tra quyền theo code (vd: 'manage_users', 'edit_product')
	public function authorize($permissionCode)
	{
		// Nếu là admin thì bỏ qua kiểm tra quyền
		if (isset($_SESSION["role_id"]) && intval($_SESSION["role_id"]) === 1) {
			return true;
		}

		// Nếu có dấu "*" trong quyền => toàn quyền
		if (isset($_SESSION["permissions"]) && in_array("*", $_SESSION["permissions"])) {
			return true;
		}

		// Nếu không có quyền thì load view lỗi
		if (!isset($_SESSION["permissions"]) || !in_array($permissionCode, $_SESSION["permissions"])) {
			$this->loadView("AccessDeniedView.php");
			exit();
		}
	}
}

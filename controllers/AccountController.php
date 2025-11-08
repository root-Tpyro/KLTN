<?php
include "models/AccountModel.php";

class AccountController extends Controller
{
	use AccountModel;

	public function register()
	{
		$this->loadView("AccountRegisterView.php");
	}

	public function registerPost()
	{
		$this->modelRegister();
	}

	public function login()
	{
		$this->loadView("AccountLoginView.php");
	}

	public function loginPost()
	{
		$result = $this->modelLogin();

		if ($result === true) {

			header("location:index.php");
			$_SESSION['toast_message'] = 'Đăng nhập thành công!';
			$_SESSION['toast_type'] = 'success';
			exit;
		} else {
			$_SESSION['toast_message'] = 'Sai email hoặc mật khẩu!';
			$_SESSION['toast_type'] = 'error';
			header("location:index.php?controller=account&action=login");
			exit;
		}
	}

	public function logout()
	{
		unset($_SESSION["customer_email"]);
		unset($_SESSION["customer_id"]);
		unset($_SESSION["customer_name"]);
		header("location:index.php");
	}

	public function verify()
	{
		$this->modelVerify();
		$this->loadView("Verify.php");
	}

	public function profile()
	{
		if (!isset($_SESSION["customer_id"])) {
			header("location:index.php?controller=account&action=login");
			exit;
		}

		$user = $this->getUserById($_SESSION["customer_id"]);
		$this->loadView("ProfileView.php", ["user" => $user]);
	}

	public function edit()
	{
		if (!isset($_SESSION["customer_id"])) {
			header("location:index.php?controller=account&action=login");
			exit;
		}

		$user = $this->getUserById($_SESSION["customer_id"]);
		$this->loadView("ProfileForm.php", [
			"user" => $user,
			"from" => $_GET["from"] ?? ""
		]);
	}

	public function editPost()
	{
		if (!isset($_SESSION["customer_id"])) {
			header("location:index.php?controller=account&action=login");
			exit;
		}

		// Cập nhật thông tin
		$this->updateUser($_SESSION["customer_id"]);

		$_SESSION['toast_message'] = 'Cập nhật thông tin thành công!';
		$_SESSION['toast_type'] = 'success';

		// ✅ Nếu người dùng đến từ trang order thì quay lại đó
		if (isset($_GET["from"]) && $_GET["from"] === "order") {
			header("location:index.php?controller=order");
		} else {
			header("location:index.php?controller=account&action=profile");
		}
		exit;
	}
}

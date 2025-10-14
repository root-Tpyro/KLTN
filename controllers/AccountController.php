<?php
// Load file model
include "models/AccountModel.php";

class AccountController extends Controller
{
	use AccountModel;

	// ---------------- ĐĂNG KÝ ----------------
	public function register()
	{
		$this->loadView("AccountRegisterView.php");
	}

	public function registerPost()
	{
		$this->modelRegister();
	}

	// ---------------- ĐĂNG NHẬP ----------------
	public function login()
	{
		$this->loadView("AccountLoginView.php");
	}

	public function loginPost()
	{
		$result = $this->modelLogin();

		if ($result === true) {
			$_SESSION['toast_message'] = 'Đăng nhập thành công!';
			$_SESSION['toast_type'] = 'success';
			header("location:index.php");
			exit;
		} else {
			$_SESSION['toast_message'] = 'Sai email hoặc mật khẩu!';
			$_SESSION['toast_type'] = 'error';
			header("location:index.php?controller=account&action=login");
			exit;
		}
	}

	// ---------------- ĐĂNG XUẤT ----------------
	public function logout()
	{
		unset($_SESSION["customer_email"]);
		unset($_SESSION["customer_id"]);
		unset($_SESSION["customer_name"]);

		header("location:index.php");
	}

	// ---------------- XÁC MINH EMAIL ----------------
	public function verify()
	{
		$this->modelVerify();
		$this->loadView("verify.php");
	}

	// ---------------- TRANG HỒ SƠ (PROFILE) ----------------
	public function profile()
	{
		// Kiểm tra đăng nhập
		if (!isset($_SESSION["customer_id"])) {
			header("location:index.php?controller=account&action=login");
			exit;
		}

		// Lấy thông tin người dùng
		$user = $this->getUserById($_SESSION["customer_id"]);

		// Truyền dữ liệu sang view
		$this->loadView("account/ProfileView.php", ["user" => $user]);
	}

	// ---------------- SỬA THÔNG TIN ----------------
	public function edit()
	{
		if (!isset($_SESSION["customer_id"])) {
			header("location:index.php?controller=account&action=login");
			exit;
		}

		$user = $this->getUserById($_SESSION["customer_id"]);
		$this->loadView("account/ProfileForm.php", ["user" => $user]);
	}

	public function editPost()
	{
		if (!isset($_SESSION["customer_id"])) {
			header("location:index.php?controller=account&action=login");
			exit;
		}

		$this->updateUser($_SESSION["customer_id"]);

		$_SESSION['toast_message'] = 'Cập nhật thông tin thành công!';
		$_SESSION['toast_type'] = 'success';
		header("location:index.php?controller=account&action=profile");
		exit;
	}
}

<?php
include "models/AccountModel.php";

class AccountController extends Controller
{
	use AccountModel;

	// ===========================
	// FORM QUÊN MẬT KHẨU
	// ===========================
	public function forgot()
	{
		$this->loadView("ForgotPasswordView.php");
	}

	// ===========================
	// XỬ LÝ FORM QUÊN MẬT KHẨU
	// ===========================
	public function forgotPost()
	{
		$email = $_POST["email"] ?? '';
		if (!$email) {
			header("location:index.php?controller=account&action=forgot&notify=empty");
			exit;
		}

		$customer = $this->getCustomerByEmail($email);
		if (!$customer) {
			header("location:index.php?controller=account&action=forgot&notify=notfound");
			exit;
		}

		$success = $this->forgotPassword($email);
		if ($success) {
			header("location:index.php?controller=account&action=forgot&notify=sent");
		} else {
			header("location:index.php?controller=account&action=forgot&notify=error");
		}
		exit;
	}

	// ===========================
	// FORM RESET MẬT KHẨU
	// ===========================
	// Hiển thị form reset mật khẩu
	public function reset()
	{
		$token = $_GET['token'] ?? '';
		if (!$token) {
			echo "Token không hợp lệ";
			return;
		}

		// Kiểm tra token hợp lệ
		$row = $this->validateResetToken($token);
		if (!$row) {
			echo "Token đã hết hạn hoặc không hợp lệ.";
			return;
		}

		// Nếu hợp lệ, load form đặt mật khẩu mới
		$this->loadView("ResetPasswordView.php", ["token" => $token]);
	}

	// Xử lý POST form reset mật khẩu
	public function resetPost()
	{
		$token = $_POST['token'] ?? '';
		$password = $_POST['password'] ?? '';
		$confirm = $_POST['password_confirm'] ?? ''; // sửa ở đây

		if (!$token || !$password || !$confirm) {
			$_SESSION['toast_message'] = 'Vui lòng điền đầy đủ thông tin.';
			$_SESSION['toast_type'] = 'error';
			header("location:index.php?controller=account&action=reset&token=$token");
			exit;
		}

		if ($password !== $confirm) {
			$_SESSION['toast_message'] = 'Mật khẩu xác nhận không khớp.';
			$_SESSION['toast_type'] = 'error';
			header("location:index.php?controller=account&action=reset&token=$token");
			exit;
		}

		$record = $this->validateResetToken($token);
		if (!$record) {
			$_SESSION['toast_message'] = 'Token không hợp lệ hoặc đã hết hạn.';
			$_SESSION['toast_type'] = 'error';
			header("location:index.php?controller=account&action=forgot");
			exit;
		}

		$this->updatePassword($record->customer_id, $password);

		$_SESSION['toast_message'] = 'Đổi mật khẩu thành công! Bạn có thể đăng nhập.';
		$_SESSION['toast_type'] = 'success';
		header("location:index.php?controller=account&action=login");
		exit;
	}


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

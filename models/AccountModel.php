<?php
trait AccountModel
{
	// ====================== ĐĂNG KÝ ======================
	public function modelRegister()
	{
		$name = $_POST["name"];
		$email = $_POST["email"];
		$address = $_POST["address"];
		$phone = $_POST["phone"];
		$password = $_POST["password"];

		$conn = Connection::getInstance();
		$check = $conn->prepare("SELECT id FROM customers WHERE email = :email");
		$check->execute(["email" => $email]);

		if ($check->rowCount() == 0) {
			$password = md5($password);
			$token = md5(uniqid(rand(), true));

			$query = $conn->prepare("
				INSERT INTO customers (name, email, address, phone, password, verify_token, is_verified)
				VALUES (:name, :email, :address, :phone, :password, :token, 0)
			");
			$query->execute([
				"name" => $name,
				"email" => $email,
				"address" => $address,
				"phone" => $phone,
				"password" => $password,
				"token" => $token
			]);

			// Gửi email xác minh (bạn giữ nguyên phần PHPMailer như trước)
			// ...
			header("location:index.php?controller=account&action=register&notify=checkmail");
		} else {
			header("location:index.php?controller=account&action=register&notify=exists");
		}
	}

	// ====================== ĐĂNG NHẬP ======================
	public function modelLogin()
	{
		$email = $_POST["email"];
		$password = md5($_POST["password"]);
		$conn = Connection::getInstance();

		$query = $conn->prepare("
			SELECT id, name, email 
			FROM customers 
			WHERE email = :email AND password = :password
		");
		$query->execute(["email" => $email, "password" => $password]);

		if ($query->rowCount() > 0) {
			$record = $query->fetch();
			$_SESSION["customer_id"] = $record->id;
			$_SESSION["customer_name"] = $record->name;
			$_SESSION["customer_email"] = $record->email;
			return true;
		}
		return false;
	}

	// ====================== XÁC MINH TÀI KHOẢN ======================
	public function modelVerify()
	{
		if (!isset($_GET['token'])) {
			$_SESSION["verify_message"] = "❌ Thiếu token xác minh.";
			return;
		}

		$token = $_GET['token'];
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT id FROM customers WHERE verify_token = :token AND is_verified = 0");
		$query->execute(["token" => $token]);

		if ($query->rowCount() > 0) {
			$update = $conn->prepare("
				UPDATE customers 
				SET is_verified = 1, verify_token = NULL 
				WHERE verify_token = :token
			");
			$update->execute(["token" => $token]);
			$_SESSION["verify_message"] = "✅ Xác minh tài khoản thành công!";
		} else {
			$_SESSION["verify_message"] = "❌ Token không hợp lệ hoặc tài khoản đã được xác minh.";
		}
	}

	// ====================== LẤY THÔNG TIN KHÁCH HÀNG ======================
	public function getUserById($id)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("
			SELECT id, name, email, address, phone, password, verify_token, is_verified
			FROM customers
			WHERE id = :id
		");
		$query->execute(["id" => $id]);
		return $query->fetch();
	}

	// ====================== CẬP NHẬT THÔNG TIN KHÁCH HÀNG ======================
	public function updateUser($id)
	{
		$conn = Connection::getInstance();
		$name = $_POST["name"];
		$address = $_POST["address"];
		$phone = $_POST["phone"];
		$password = $_POST["password"] ?? "";

		if ($password != "") {
			$password = md5($password);
			$query = $conn->prepare("
				UPDATE customers 
				SET name = :name, address = :address, phone = :phone, password = :password 
				WHERE id = :id
			");
			$query->execute([
				"name" => $name,
				"address" => $address,
				"phone" => $phone,
				"password" => $password,
				"id" => $id
			]);
		} else {
			$query = $conn->prepare("
				UPDATE customers 
				SET name = :name, address = :address, phone = :phone 
				WHERE id = :id
			");
			$query->execute([
				"name" => $name,
				"address" => $address,
				"phone" => $phone,
				"id" => $id
			]);
		}
	}
}

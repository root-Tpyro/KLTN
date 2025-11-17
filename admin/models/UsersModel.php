<?php
trait UsersModel
{
	// Lấy danh sách user (có phân trang)
	public function modelRead($recordPerPage)
	{
		$page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
		$from = $page * $recordPerPage;
		$conn = Connection::getInstance();

		// Lấy users + tên vai trò (role_name)
		$query = $conn->query("
			SELECT u.*, r.name AS role_name
			FROM users u
			LEFT JOIN roles r ON u.role_id = r.id
			ORDER BY u.id DESC
			LIMIT $from, $recordPerPage
		");
		return $query->fetchAll();
	}

	// Đếm tổng số user
	public function modelTotal()
	{
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT id FROM users");
		return $query->rowCount();
	}

	// Lấy 1 user theo id
	public function modelGetRecord($id)
	{
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT * FROM users WHERE id=$id");
		return $query->fetch();
	}

	// Xóa user
	public function modelDelete($id)
	{
		$conn = Connection::getInstance();
		$conn->query("DELETE FROM users WHERE id=$id");
	}

	// ====== QUẢN LÝ ROLE ======
	// Lấy danh sách roles
	public function modelGetRoles()
	{
		$conn = Connection::getInstance();
		$query = $conn->query("SELECT * FROM roles ORDER BY id ASC");
		return $query->fetchAll();
	}

	// ====== TẠO MỚI USER ======

	public function activateUser($id)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("UPDATE users SET status = 1 WHERE id = :id");
		$query->execute(["id" => $id]);
	}

	public function deactivateUser($id)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("UPDATE users SET status = 0 WHERE id = :id");
		$query->execute(["id" => $id]);
	}
	// ====== TẠO MỚI USER ======
	public function modelCreate()
	{
		$name = $_POST["name"];
		$email = $_POST["email"];
		$password = md5($_POST["password"]);
		$role_id = $_POST["role_id"];
		$phone = $_POST["phone"] ?? null;
		$address = $_POST["address"] ?? null;

		// Chuyển gender từ form sang ENUM
		$gender_input = $_POST["gender"] ?? null;
		$gender = null;
		if ($gender_input == 'male' || $gender_input == 'female' || $gender_input == 'other') {
			$gender = $gender_input;
		}

		$conn = Connection::getInstance();
		$query = $conn->prepare("
        INSERT INTO users 
        SET name=:_name, email=:_email, password=:_password, role_id=:_role_id,
            phone=:_phone, address=:_address, gender=:_gender
    ");
		$query->execute([
			":_name" => $name,
			":_email" => $email,
			":_password" => $password,
			":_role_id" => $role_id,
			":_phone" => $phone,
			":_address" => $address,
			":_gender" => $gender
		]);
	}

	// ====== CẬP NHẬT USER ======
	public function modelUpdate($id)
	{
		$name = $_POST["name"];
		$password = $_POST["password"];
		$role_id = $_POST["role_id"];
		$phone = $_POST["phone"] ?? null;
		$address = $_POST["address"] ?? null;

		$gender_input = $_POST["gender"] ?? null;
		$gender = null;
		if ($gender_input == 'male' || $gender_input == 'female' || $gender_input == 'other') {
			$gender = $gender_input;
		}

		$conn = Connection::getInstance();
		$query = $conn->prepare("
        UPDATE users 
        SET name=:_name, role_id=:_role_id,
            phone=:_phone, address=:_address, gender=:_gender
        WHERE id=:_id
    ");
		$query->execute([
			":_name" => $name,
			":_role_id" => $role_id,
			":_phone" => $phone,
			":_address" => $address,
			":_gender" => $gender,
			":_id" => $id
		]);

		if ($password != "") {
			$query = $conn->prepare("UPDATE users SET password=:_password WHERE id=:_id");
			$query->execute([
				":_password" => md5($password),
				":_id" => $id
			]);
		}
	}
}

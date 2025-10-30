<?php

trait LoginModel
{
	public function modelLogin()
	{
		$email = $_POST["email"];
		$password = $_POST["password"];

		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT * FROM users WHERE email = :email");
		$query->execute([":email" => $email]);
		$record = $query->fetch(PDO::FETCH_OBJ);

		if ($record) {
			if ($record->password == md5($password)) {
				// ✅ Lưu thông tin cơ bản
				$_SESSION["user_id"] = $record->id;
				$_SESSION["email"] = $record->email;
				$_SESSION["user_name"] = $record->name;
				$_SESSION["role_id"] = $record->role_id;

				// ✅ Nếu là admin (role_id = 1) => cho toàn quyền
				if ($record->role_id == 1) {
					$_SESSION["permissions"] = ["*"]; // dấu * tượng trưng cho toàn quyền
				} else {
					// ✅ Lấy danh sách quyền từ role_id (các role thường)
					$permQuery = $conn->prepare("
                    SELECT p.code FROM role_permissions rp
                    JOIN permissions p ON rp.permission_id = p.id
                    WHERE rp.role_id = :role_id
                ");
					$permQuery->execute([":role_id" => $record->role_id]);
					$_SESSION["permissions"] = $permQuery->fetchAll(PDO::FETCH_COLUMN);
				}

				header("location:index.php");
				exit();
			} else {
				echo '<script>alert("Sai mật khẩu!"); window.location.href="index.php?controller=login";</script>';
				exit();
			}
		} else {
			echo '<script>alert("Tài khoản không tồn tại!"); window.location.href="index.php?controller=login";</script>';
			exit();
		}
	}
}

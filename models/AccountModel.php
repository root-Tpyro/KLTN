<?php
trait AccountModel
{

	public function validateResetToken($token)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT customer_id FROM tokens WHERE token = :token AND type = 'reset_password'");
		$query->execute(["token" => $token]);
		return $query->fetch();
	}

	public function updatePassword($customer_id, $password)
	{
		$hashed = password_hash($password, PASSWORD_BCRYPT);
		$conn = Connection::getInstance();
		$update = $conn->prepare("UPDATE customers SET password = :pw WHERE id = :id");
		$update->execute([
			"pw" => $hashed,
			"id" => $customer_id
		]);

		$del = $conn->prepare("DELETE FROM tokens WHERE customer_id = :id AND type='reset_password'");
		$del->execute(["id" => $customer_id]);
	}

	public function getCustomerByEmail($email)
	{
		$conn = Connection::getInstance();
		$query = $conn->prepare("SELECT * FROM customers WHERE email = :email");
		$query->execute(["email" => $email]);
		return $query->fetch();
	}

	// ============================
	// TẠO TOKEN RESET PASSWORD
	// ============================
	public function createResetToken($customer_id)
	{
		$token = bin2hex(random_bytes(32));
		$conn = Connection::getInstance();

		$insert = $conn->prepare("
            INSERT INTO tokens (customer_id, token, type) 
            VALUES (:cid, :token, 'reset_password')
        ");
		$insert->execute([
			"cid" => $customer_id,
			"token" => $token
		]);

		return $token;
	}

	// ============================
	// KIỂM TRA TOKEN RESET PASSWORD
	// ============================


	// ============================
	// CẬP NHẬT MẬT KHẨU MỚI
	// ============================


	// ============================
	// QUÊN MẬT KHẨU – GỬI EMAIL RESET
	// ============================
	public function forgotPassword($email)
	{
		$customer = $this->getCustomerByEmail($email);
		if (!$customer) return false;

		$token = $this->createResetToken($customer->id);
		$resetLink = "http://localhost/KLTN/index.php?controller=account&action=reset&token=$token";

		require("PHPMailer-master/src/PHPMailer.php");
		require("PHPMailer-master/src/SMTP.php");
		require("PHPMailer-master/src/Exception.php");

		$mail = new PHPMailer\PHPMailer\PHPMailer();
		$mail->IsSMTP();
		$mail->SMTPDebug = 0; // bật debug để xem lỗi
		$mail->Debugoutput = 'html';
		$mail->SMTPAuth = true;
		$mail->SMTPSecure = 'ssl'; // hoặc thử 'tls'
		$mail->Host = "smtp.gmail.com";
		$mail->Port = 465; // ssl
		$mail->IsHTML(true);
		$mail->Username = "ngiangdo76@gmail.com";
		$mail->Password = "ssxjzgrvaehumuyj";
		$mail->SetFrom("ngiangdo76@gmail.com", "AB Beauty World");
		$mail->AddAddress($email);
		$mail->CharSet = "UTF-8";
		$mail->Subject = "Khôi phục mật khẩu - AB Beauty World";

		$mail->Body = "
        <div>
            <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu.</p>
            <p>Nhấp vào liên kết sau để tạo mật khẩu mới:</p>
            <a href='$resetLink'>$resetLink</a>
            <p>Nếu bạn không yêu cầu, hãy bỏ qua email này.</p>
        </div>
    ";

		$mail->AltBody = "Chúng tôi nhận được yêu cầu đặt lại mật khẩu. Link: $resetLink";

		if (!$mail->Send()) {
			echo "Mailer Error: " . $mail->ErrorInfo;
			return false;
		}

		return true;
	}

	public function modelLogin()
	{
		$email = $_POST["email"];
		$password = $_POST["password"];
		$conn = Connection::getInstance();

		$query = $conn->prepare("SELECT id, email, name, password, is_verified FROM customers WHERE email = :email");
		$query->execute(["email" => $email]);

		if ($query->rowCount() > 0) {
			$record = $query->fetch();

			if ($record->email === 'ngiangdo76@gmail.com') {
				// Tài khoản chính: BCRYPT + xác minh
				if (!password_verify($password, $record->password)) return false;

				if ($record->is_verified == 0) {
					$_SESSION['toast_message'] = 'Tài khoản chưa được xác minh. Vui lòng kiểm tra email!';
					$_SESSION['toast_type'] = 'warning';
					header("location:index.php?controller=account&action=login");
					exit;
				}
			} else {
				// Tài khoản fake/demo: MD5
				if (md5($password) !== $record->password) return false;
			}

			// Đăng nhập thành công
			$_SESSION["customer_email"] = $record->email;
			$_SESSION["customer_id"] = $record->id;
			$_SESSION["customer_name"] = $record->name;

			return true;
		}

		return false;
	}


	// ====================== ĐĂNG KÝ ======================
	public function modelRegister()
	{
		$name = $_POST["name"];
		$email = $_POST["email"];
		$address = $_POST["address"];
		$phone = $_POST["phone"];
		$password = $_POST["password"];

		$conn = Connection::getInstance();

		// 1️⃣ Kiểm tra email tồn tại
		$check = $conn->prepare("SELECT id FROM customers WHERE email = :email");
		$check->execute(["email" => $email]);

		if ($check->rowCount() > 0) {
			$_SESSION['pending_email'] = $email;
			header("location:index.php?controller=account&action=register&notify=exists");
			exit;
		}

		// 2️⃣ Mã hóa mật khẩu
		$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

		// 3️⃣ Tạo tài khoản (chưa xác minh)
		$query = $conn->prepare("
			INSERT INTO customers (name, email, address, phone, password, is_verified) 
			VALUES (:name, :email, :address, :phone, :password, 0)
		");
		$query->execute([
			"name" => $name,
			"email" => $email,
			"address" => $address,
			"phone" => $phone,
			"password" => $hashedPassword
		]);

		$customer_id = $conn->lastInsertId();

		// 4️⃣ Tạo token xác minh và lưu vào bảng tokens
		$token = bin2hex(random_bytes(32)); // random an toàn
		$insertToken = $conn->prepare("
			INSERT INTO tokens (customer_id, token, type) 
			VALUES (:cid, :token, 'verify')
		");
		$insertToken->execute([
			"cid" => $customer_id,
			"token" => $token
		]);

		// 🔹 Lưu email và token vào session để tab checkmail biết
		$_SESSION['pending_email'] = $email;
		$_SESSION['pending_token'] = $token;

		// 5️⃣ Gửi email xác thực
		require("PHPMailer-master/src/PHPMailer.php");
		require("PHPMailer-master/src/SMTP.php");
		require("PHPMailer-master/src/Exception.php");

		$mail = new PHPMailer\PHPMailer\PHPMailer();
		$mail->IsSMTP();
		$mail->SMTPAuth = true;
		$mail->SMTPSecure = 'ssl';
		$mail->Host = "smtp.gmail.com";
		$mail->Port = 465;
		$mail->IsHTML(true);
		$mail->Username = "ngiangdo76@gmail.com";
		$mail->Password = "ssxjzgrvaehumuyj";
		$mail->SetFrom("ngiangdo76@gmail.com", "AB Beauty World");
		$mail->AddAddress($email);
		$mail->CharSet = "UTF-8";
		$mail->Subject = "Xác nhận tài khoản của bạn tại AB Beauty World";

		$verifyLink = "http://localhost/KLTN/index.php?controller=account&action=verify&token=$token";

		$mail->Body = '
  <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; background-color: #ffffff; border: 1px solid #eee; border-radius: 8px; overflow: hidden;">
    <div style="background-color: #000; color: #fff; text-align: center; padding: 20px;">
      <h1 style="margin: 0; font-size: 24px; letter-spacing: 1px;">AB BEAUTY WORLD</h1>
    </div>

    <div style="padding: 25px 30px; color: #333;">
      <h2 style="color: #111; font-size: 22px;">Xác minh tài khoản của bạn</h2>
      <p>Xin chào <b>' . htmlspecialchars($name) . '</b>,</p>
      <p>Cảm ơn bạn đã đăng ký tại <b>AB Beauty World</b>! Vui lòng nhấn vào nút bên dưới để xác minh tài khoản của bạn.</p>

      <div style="text-align: center; margin: 30px 0;">
        <a href="' . $verifyLink . '" 
           style="background-color: #e91e63; color: white; padding: 12px 25px; border-radius: 30px; text-decoration: none; font-weight: bold; display: inline-block;">
           Xác minh tài khoản
        </a>
      </div>

      <p>Nếu bạn không yêu cầu tạo tài khoản, vui lòng bỏ qua email này.</p>

      <hr style="border: none; border-top: 1px solid #eee; margin: 25px 0;">
      <p style="font-size: 13px; color: #777;">Liên kết này chỉ có hiệu lực một lần. Đừng chia sẻ đường dẫn này với người khác.</p>
    </div>

    <div style="background-color: #f9f9f9; padding: 15px; text-align: center; color: #999; font-size: 12px;">
      © ' . date("Y") . ' AB Beauty World. Mọi quyền được bảo lưu.<br>
      <a href="https://abbeautyworld.vn" style="color: #999; text-decoration: none;">abbeautyworld.vn</a>
    </div>
  </div>
';


		if ($mail->Send()) {
			header("location:index.php?controller=account&action=register&notify=checkmail");
		} else {
			echo "Lỗi gửi mail: " . $mail->ErrorInfo;
		}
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

		// 1️⃣ Tìm token hợp lệ
		$query = $conn->prepare("
			SELECT c.id 
			FROM customers c 
			JOIN tokens t ON c.id = t.customer_id 
			WHERE t.token = :token AND t.type = 'verify' 
				AND c.is_verified = 0
		");
		$query->execute(["token" => $token]);

		if ($query->rowCount() > 0) {
			$record = $query->fetch();

			// 2️⃣ Cập nhật trạng thái xác minh
			$update = $conn->prepare("UPDATE customers SET is_verified = 1 WHERE id = :id");
			$update->execute(["id" => $record->id]);

			// 3️⃣ Xóa token sau khi dùng
			$delete = $conn->prepare("DELETE FROM tokens WHERE customer_id = :id AND type = 'verify'");
			$delete->execute(["id" => $record->id]);

			$_SESSION["verify_message"] = "✅ Xác minh tài khoản thành công!";
		} else {
			$_SESSION["verify_message"] = "❌ Token không hợp lệ hoặc tài khoản đã được xác minh.";
		}
	}

	// ====================== KIỂM TRA XÁC MINH (AJAX) ======================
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

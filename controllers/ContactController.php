<?php
// Load ContactModel
include "models/ContactModel.php";

class ContactController extends Controller
{
    use ContactModel;

    // Trang liên hệ
    public function index()
    {
        $this->loadView("ContactView.php");
    }

    // Xử lý gửi form
    public function send()
    {
        // Lấy dữ liệu từ form POST
        $name    = isset($_POST["name"]) ? trim($_POST["name"]) : "";
        $email   = isset($_POST["email"]) ? trim($_POST["email"]) : "";
        $phone   = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
        $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";

        // Kiểm tra dữ liệu đơn giản
        if ($name == "" || $email == "" || $message == "") {
            $error = "Vui lòng nhập đầy đủ thông tin bắt buộc!";
            $this->loadView("ContactView.php", ["error" => $error]);
            return;
        }

        // Gửi vào database
        $save = $this->modelSendContact($name, $email, $phone, $message);

        if ($save) {
            $success = "Gửi thông tin thành công! Chúng tôi sẽ phản hồi sớm nhất.";
            $this->loadView("ContactView.php", ["success" => $success]);
        } else {
            $error = "Có lỗi xảy ra, vui lòng thử lại!";
            $this->loadView("ContactView.php", ["error" => $error]);
        }
    }
}
?>

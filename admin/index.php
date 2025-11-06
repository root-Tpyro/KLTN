<?php
session_start();

// Hiển thị lỗi khi dev (ẩn khi deploy)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- Nạp file core ---
require_once "../application/Connection.php";
require_once "../application/Controller.php";
// --- Nạp autoload của Composer (để dùng PhpSpreadsheet, PHPMailer, v.v.) ---
require_once "../vendor/autoload.php";


// --- Nhận controller & action từ URL ---
$controller = isset($_GET["controller"]) ? trim($_GET["controller"]) : "Home";
$action     = isset($_GET["action"]) ? trim($_GET["action"]) : "index";

// --- Chuyển controller thành PascalCase: suppliers → SuppliersController ---
$controllerFormatted = str_replace(' ', '', ucwords(strtolower(str_replace('-', ' ', $controller))));
$classController     = $controllerFormatted . "Controller";
$fileController      = "controllers/" . $classController . ".php";

// --- Kiểm tra tồn tại file controller ---
if (file_exists($fileController)) {
    include $fileController;

    // --- Kiểm tra tồn tại class controller ---
    if (class_exists($classController)) {
        $obj = new $classController();

        // --- Kiểm tra tồn tại action ---
        if (method_exists($obj, $action)) {
            $obj->$action();
        } else {
            echo "❌ Không tìm thấy phương thức '<b>$action</b>' trong controller '<b>$classController</b>'.";
        }
    } else {
        echo "❌ File '$fileController' tồn tại nhưng không có class '<b>$classController</b>'.";
    }
} else {
    echo "❌ Không tìm thấy file controller '<b>$fileController</b>'.";
}
?>

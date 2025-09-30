<?php










// Thiết lập thời gian sống của session (ví dụ: 7 ngày)
ini_set('session.gc_maxlifetime', 604800); // 604800 giây = 7 ngày
session_set_cookie_params(604800); // Cookie session cũng sống 7 ngày
session_start();
// ...existing code..
//load file Connection.php
include "application/Connection.php";
//load file controller
include "application/Controller.php";
?>
 <?php
	$controller = isset($_GET["controller"]) ? $_GET["controller"] : "Home";
	// //viet hoa chu dau tien
	// $controller = uncfirst($controller);
	$action = isset($_GET["action"]) ? $_GET["action"] : "index";
	//noi chuoi de thanh file controller vat ly
	$fileController = "controllers/$controller" . "Controller.php";

	$classController = "$controller" . "Controller";
	//kiem tra xem file vat ly co ton tai khong, neu co thi load no
	if (file_exists($fileController)) {
		include $fileController;
		//khoi tao object
		$obj = new $classController();
		//goi den ham trong object
		$obj->$action();
	}
	if ($controller == "customerorders") {
		require_once "controllers/CustomerOrdersController.php";

		$controllerInstance = new CustomerOrdersController();
	}

	?>
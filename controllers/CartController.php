<?php
include "models/CartModel.php";
class CartController extends Controller
{

    public function updateQty()
    {
        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        $qty = isset($_POST["qty"]) ? max(1, (int)$_POST["qty"]) : 1;

        if ($id <= 0 || !isset($_SESSION["cart"][$id])) {
            header("Content-Type: application/json");
            echo json_encode([
                "status" => "error",
                "message" => "Sản phẩm không tồn tại trong giỏ hàng."
            ]);
            exit();
        }

        // cập nhật giỏ
        $this->cartUpdate($id, $qty);

        $lineTotal = $_SESSION["cart"][$id]["price"] * $_SESSION["cart"][$id]["number"];
        $cartTotal = $this->cartTotal();

        header("Content-Type: application/json");
        echo json_encode([
            "status" => "success",
            "id" => $id,
            "qty" => $_SESSION["cart"][$id]["number"],
            "lineTotal" => number_format($lineTotal),   // hoặc để raw nếu muốn JS format
            "cartTotal" => number_format($cartTotal),
            "cartNumber" => $this->cartNumber()  // <<< thêm dòng này

        ]);
        exit();
    }




    //ke thua class CartModel
    use CartModel;
    //ham tao
    public function __construct()
    {
        //neu gio hang chua ton tai thi khoi tao no
        if (isset($_SESSION["cart"]) == false)
            $_SESSION["cart"] = array();
    }
    //them san pham vao gio hang
    public function create()
    {
        $id = $_GET["id"] ?? 0;
        $this->cartAdd($id);

        // DEBUG LOG


        $_SESSION['toast_message'] = ' Đã thêm sản phẩm vào giỏ hàng';

        header("Location: index.php?controller=cart");
        exit();
    }


    //hien thi gio hang
    public function index()
    {
        $this->loadView("CartView.php");
    }
    //xoa san pham khoi gio hang
    public function delete()
    {
        $id = isset($_GET["id"]) ? $_GET["id"] : 0;
        //goi ham cartDelete de them san pham vao gio hang
        $this->cartDelete($id);
        //quay tro lai trang gio hang
        header("location:index.php?controller=cart");
    }
}

<?php
trait OrderModel
{
    // sau này bạn sẽ viết hàm xử lý lưu đơn hàng ở đây
    public function getCustomerInfo($customer_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM customers WHERE id = :id");
        $query->execute([":id" => $customer_id]);
        return $query->fetch();
    }
    public function getCart()
    {
        if (isset($_SESSION["cart"]) && count($_SESSION["cart"]) > 0) {
            return $_SESSION["cart"];
        }
        return [];
    }
}

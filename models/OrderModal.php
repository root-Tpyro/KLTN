<?php
trait OrderModel
{
    // Lấy thông tin khách hàng theo id
    public function getCustomerInfo($customer_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM customers WHERE id = :id");
        $query->execute([":id" => $customer_id]);
        return $query->fetch();
    }

    // Lấy giỏ hàng từ session
    public function getCart()
    {
        if (isset($_SESSION["cart"]) && count($_SESSION["cart"]) > 0) {
            return $_SESSION["cart"];
        }
        return [];
    }
    public function cartTotal()
    {
        $total = 0;
        foreach ($_SESSION['cart'] as $product) {
            $total += $product['price'] * $product['number'];
        }
        return $total;
    }

    // Tạo đơn hàng mới
    public function createOrder($customer_id, $payment_method, $cart)
    {
        $conn = Connection::getInstance();

        // Tính tổng tiền từ giỏ hàng
        $total_price = 0;
        foreach ($cart as $item) {
            $total_price += $item["number"] * $item["price"];
        }

        // Insert vào bảng orders
        $query = $conn->prepare("INSERT INTO orders (customer_id, total_price, create_at, status, payment_method, payment_status) 
                                 VALUES (:customer_id, :total_price, NOW(), 'pending', :payment_method, 'unpaid')");
        $query->execute([
            ":customer_id" => $customer_id,
            ":total_price" => $total_price,
            ":payment_method" => $payment_method
        ]);

        // Lấy id đơn hàng vừa tạo
        $order_id = $conn->lastInsertId();

        // Lưu chi tiết đơn hàng
        foreach ($cart as $product) {
            $this->createOrderDetail($order_id, $product["id"], $product["number"], $product["price"]);
        }

        return $order_id;
    }

    // Tạo chi tiết đơn hàng
    public function createOrderDetail($order_id, $product_id, $quantity, $price)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("INSERT INTO orderdetails (order_id, product_id, number, price) 
                                 VALUES (:order_id, :product_id, :quantity, :price)");
        $query->execute([
            ":order_id" => $order_id,
            ":product_id" => $product_id,
            ":quantity" => $quantity,
            ":price" => $price
        ]);
    }
}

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

    // Tính tổng tiền trong giỏ hàng
    public function cartTotal()
    {
        $total = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $product) {
                $total += $product['price'] * $product['number'];
            }
        }
        return $total;
    }

    // Tạo đơn hàng mới (có áp dụng mã giảm giá)
    public function createOrder($customer_id, $payment_method, $cart)
    {
        $conn = Connection::getInstance();

        // 1. Tính tổng tiền gốc
        $total_price = 0;
        foreach ($cart as $item) {
            $total_price += $item["number"] * $item["price"];
        }

        // Mặc định nếu không có mã giảm
        $coupon_id = null;
        $discount_percent = 0;

        // 2. Kiểm tra mã giảm giá
        if (isset($_SESSION["coupon"])) {
            $coupon = $_SESSION["coupon"];
            $coupon_id = $coupon["id"];
            $discount_percent = $coupon["percent"];

            // Tính giảm giá
            $discount = ($total_price * $discount_percent) / 100;
            $total_price -= $discount;

            // Cập nhật lượt dùng
            $query = $conn->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = :id");
            $query->execute([":id" => $coupon_id]);

            unset($_SESSION["coupon"]);
        }

        // 3. Lưu đơn hàng (có coupon_id + discount)
        $query = $conn->prepare("
    INSERT INTO orders (
        customer_id, total_price, create_at, status, payment_method, payment_status, coupon_id
    ) VALUES (
        :customer_id, :total_price, NOW(), 'pending', :payment_method, 'unpaid', :coupon_id
    )
");

        $query->execute([
            ":customer_id" => $customer_id,
            ":total_price" => $total_price,
            ":payment_method" => $payment_method,
            ":coupon_id" => $coupon_id // lấy từ session ở trên
        ]);

        // 4. Lấy id đơn hàng
        $order_id = $conn->lastInsertId();

        // 5. Lưu chi tiết sản phẩm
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

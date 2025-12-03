<?php
trait OrderDetailModel
{
    // Lấy thông tin chi tiết của 1 đơn hàng
    public function getOrderById($order_id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
            SELECT 
                orders.*,
                customers.name AS customer_name,
                customers.email AS customer_email,
                customers.phone AS customer_phone,
                customers.address AS customer_address,
                coupons.code AS discount_code,
                coupons.discount_percent
            FROM orders
            INNER JOIN customers ON customers.id = orders.customer_id
            LEFT JOIN coupons ON coupons.id = orders.coupon_id
            WHERE orders.id = :order_id
            LIMIT 1
        ");
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy danh sách sản phẩm trong đơn
    public function getOrderItems($order_id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
            SELECT 
                od.product_id,
                p.name,
                p.photo,
                od.number AS quantity,
                od.price
            FROM orderdetails AS od
            INNER JOIN products AS p ON p.id = od.product_id
            WHERE od.order_id = :order_id
        ");
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Tính tổng tiền trước giảm
    public function getOrderTotalBeforeDiscount($order_id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
            SELECT SUM(price * number) AS total
            FROM orderdetails
            WHERE order_id = :order_id
        ");
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return $result->total ?? 0;
    }
}

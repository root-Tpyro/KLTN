<?php
class OrderHistoryModel
{
    // Lấy tất cả đơn hàng của khách hàng
    public function getOrdersByCustomer($customer_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
        SELECT 
            orders.*, 
            customers.name AS customer_name,
            coupons.code AS discount_code,
            coupons.discount_percent
    
        FROM orders
        INNER JOIN customers ON customers.id = orders.customer_id
        LEFT JOIN coupons ON coupons.id = orders.coupon_id
        WHERE orders.customer_id = $customer_id
        ORDER BY orders.id DESC
    ");
        return $query->fetchAll();
    }

    public function getOrderTotalBeforeDiscount($order_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
        SELECT SUM(orderdetails.price * orderdetails.number) AS total
        FROM orderdetails
        WHERE orderdetails.order_id = $order_id
    ");
        $result = $query->fetch();
        return $result->total ?? 0;
    }



    // Lấy danh sách sản phẩm trong đơn hàng
    public function getOrderDetails($order_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
            SELECT 
                products.id AS product_id,
                products.name, 
                products.photo,
                orderdetails.number AS quantity,
                orderdetails.price
            FROM orderdetails
            INNER JOIN products ON products.id = orderdetails.product_id
            WHERE orderdetails.order_id = $order_id
        ");
        return $query->fetchAll();
    }
    public function cancelOrder($id)
    {
        $conn = Connection::getInstance();

        // Kiểm tra chỉ cho phép hủy khi đang ở trạng thái 'pending'
        $check = $conn->query("SELECT status FROM orders WHERE id = $id");
        $order = $check->fetch();

        if ($order && $order->status == 'pending') {
            $conn->query("UPDATE orders SET status = 'canceled' WHERE id = $id");
        }
    }

    public function saveReturnRequest($id, $reason)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
        UPDATE orders
        SET
            return_reason = :reason,
            return_status = 'pending'
        WHERE id = :id
    ");
        $query->execute([":reason" => $reason, ":id" => $id]);
    }
}

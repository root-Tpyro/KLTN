<?php
class OrderHistoryModel
{
    // Lấy tất cả đơn hàng của khách hàng
    public function getOrdersByCustomer($customer_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
            SELECT orders.*, customers.name AS customer_name
            FROM orders
            INNER JOIN customers ON customers.id = orders.customer_id
            WHERE orders.customer_id = $customer_id
            ORDER BY orders.id DESC
        ");
        return $query->fetchAll();
    }

    // Lấy thông tin chi tiết 1 đơn hàng
    public function getOrder($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
            SELECT orders.*, customers.name AS customer_name
            FROM orders
            INNER JOIN customers ON customers.id = orders.customer_id
            WHERE orders.id = $id
        ");
        return $query->fetch();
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
}

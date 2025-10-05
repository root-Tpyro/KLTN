<?php
class OrderHistoryModel
{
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

    public function getOrderDetails($order_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
            SELECT products.name, orderdetails.number, orderdetails.price
            FROM orderdetails
            INNER JOIN products ON products.id = orderdetails.product_id
            WHERE orderdetails.order_id = $order_id
        ");
        return $query->fetchAll();
    }
}

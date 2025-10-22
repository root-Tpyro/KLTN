<?php
trait HomeModel
{
    // Tổng số đơn hàng
    public function getTotalOrders()
    {
        $conn = Connection::getInstance();
        return $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    // Tổng số bài viết
    public function getTotalPosts()
    {
        $conn = Connection::getInstance();
        return $conn->query("SELECT COUNT(*) FROM news")->fetchColumn();
    }

    // Tổng số sản phẩm
    public function getTotalProducts()
    {
        $conn = Connection::getInstance();
        return $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }

    // Tổng số khách hàng
    public function getTotalCustomers()
    {
        $conn = Connection::getInstance();
        return $conn->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }

    // Doanh thu từng tháng
    public function getMonthlyRevenue()
    {
        $conn = Connection::getInstance();
        $monthlyRevenue = [];

        // Năm hiện tại
        $year = date('Y');

        for ($month = 1; $month <= 12; $month++) {
            // Xác định ngày đầu và cuối tháng
            $start = sprintf('%s-%02d-01 00:00:00', $year, $month);
            $end = date('Y-m-t 23:59:59', strtotime($start));

            // Tính doanh thu các đơn KHÔNG bị huỷ
            $query = $conn->prepare("
            SELECT SUM(total_price) AS revenue
            FROM orders
            WHERE create_at BETWEEN :start AND :end
              AND status <> 'canceled'
        ");
            $query->execute([
                ':start' => $start,
                ':end' => $end
            ]);

            $row = $query->fetch(PDO::FETCH_ASSOC);
            $monthlyRevenue[] = round($row['revenue'] ?? 0, 0);
        }

        return $monthlyRevenue;
    }
    public function getMonthlyOrders()
    {
        $conn = Connection::getInstance();
        $monthlyOrders = [];

        $year = date('Y');

        for ($month = 1; $month <= 12; $month++) {
            $start = sprintf('%s-%02d-01 00:00:00', $year, $month);
            $end = date('Y-m-t 23:59:59', strtotime($start));

            $query = $conn->prepare("
            SELECT COUNT(*) AS total_orders
            FROM orders
            WHERE create_at BETWEEN :start AND :end
              AND status <> 'canceled'
        ");
            $query->execute([
                ':start' => $start,
                ':end' => $end
            ]);

            $row = $query->fetch(PDO::FETCH_ASSOC);
            $monthlyOrders[] = (int)($row['total_orders'] ?? 0);
        }

        return $monthlyOrders;
    }
}

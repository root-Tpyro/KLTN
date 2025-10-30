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
    // Biểu đồ tròn: Sản phẩm bán được theo danh mục
    public function getCategorySales()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
            SELECT categories.name AS category_name, 
                   COALESCE(SUM(orderdetails.number), 0) AS total_sold
            FROM categories
            LEFT JOIN products ON products.category_id = categories.id
            LEFT JOIN orderdetails ON orderdetails.product_id = products.id
            LEFT JOIN orders ON orders.id = orderdetails.order_id
            WHERE orders.status <> 'canceled' OR orders.status IS NULL
            GROUP BY categories.id
        ");

        $data = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $data[$row['category_name']] = (int)$row['total_sold'];
        }

        // Sắp xếp giảm dần theo số sản phẩm bán
        arsort($data);

        // Lấy top 10
        $data = array_slice($data, 0, 7, true);

        return $data;
    }
    // 
    // Top 5 khách hàng thân thiết (mua nhiều tiền nhất)
    public function getTopCustomers()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
            SELECT 
                customers.name AS customer_name, 
                COUNT(orders.id) AS total_orders,
                SUM(orders.total_price) AS total_spent
            FROM customers
            LEFT JOIN orders ON orders.customer_id = customers.id
            WHERE orders.status <> 'canceled'
            GROUP BY customers.id
            ORDER BY total_spent DESC
            LIMIT 5
        ");

        return $query->fetchAll(PDO::FETCH_OBJ);
    }
    public function getTopProducts($recordPerPage)
    {
        $conn = Connection::getInstance();

        // Xác định trang hiện tại
        $page = isset($_GET["p"]) && $_GET["p"] > 0 ? (int)$_GET["p"] : 1;
        $from = ($page - 1) * $recordPerPage;

        // Truy vấn có phân trang
        $query = $conn->prepare("
        SELECT 
            products.id,
            products.name,
            products.photo,
            products.price,
            products.discount,
            SUM(orderdetails.number) AS total_quantity,
            SUM(orderdetails.number * orderdetails.price) AS total_revenue
        FROM products
        JOIN orderdetails ON orderdetails.product_id = products.id
        JOIN orders ON orders.id = orderdetails.order_id
        WHERE orders.status <> 'canceled'
        GROUP BY products.id
        ORDER BY total_quantity DESC
        LIMIT :from, :recordPerPage
    ");

        $query->bindValue(":from", $from, PDO::PARAM_INT);
        $query->bindValue(":recordPerPage", $recordPerPage, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // Tổng số trang
    public function getTopProductsTotalPage($recordPerPage)
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
        SELECT COUNT(DISTINCT products.id)
        FROM products
        JOIN orderdetails ON orderdetails.product_id = products.id
        JOIN orders ON orders.id = orderdetails.order_id
        WHERE orders.status <> 'canceled'
    ");
        $total = $query->fetchColumn();
        return ceil($total / $recordPerPage);
    }
    public function getFilteredStatistics($type, $year = null, $month = null, $yearOnly = null, $weekOption = null, $from = null, $to = null)
    {
        $conn = Connection::getInstance();

        // --- Xác định khoảng thời gian lọc ---
        switch ($type) {
            case 'month':
                $year = $year ?: date('Y');
                $month = $month ?: date('m');
                $start = sprintf('%s-%02d-01 00:00:00', $year, $month);
                $end = date('Y-m-t 23:59:59', strtotime($start));
                break;

            case 'year':
                $year = $yearOnly ?: date('Y');
                $start = "$year-01-01 00:00:00";
                $end = "$year-12-31 23:59:59";
                break;

            case 'week':
                if ($weekOption === 'previous') {
                    $start = date('Y-m-d 00:00:00', strtotime('monday last week'));
                    $end = date('Y-m-d 23:59:59', strtotime('sunday last week'));
                } else {
                    $start = date('Y-m-d 00:00:00', strtotime('monday this week'));
                    $end = date('Y-m-d 23:59:59', strtotime('sunday this week'));
                }
                break;

            case 'range':
                $start = $from ? $from . ' 00:00:00' : date('Y-01-01 00:00:00');
                $end = $to ? $to . ' 23:59:59' : date('Y-12-31 23:59:59');
                break;

            default:
                $year = date('Y');
                $start = "$year-01-01 00:00:00";
                $end = "$year-12-31 23:59:59";
                break;
        }

        // --- Doanh thu + đơn hàng ---
        $query = $conn->prepare("
        SELECT SUM(total_price) AS total_revenue, COUNT(*) AS total_orders
        FROM orders
        WHERE create_at BETWEEN :start AND :end
          AND status <> 'canceled'
    ");
        $query->execute([':start' => $start, ':end' => $end]);
        $stats = $query->fetch(PDO::FETCH_ASSOC);

        // --- Doanh thu theo tháng (nếu lọc theo năm) ---
        $revenue = [];
        $orders = [];
        if ($type == 'year' || $type == 'default_year') {
            for ($m = 1; $m <= 12; $m++) {
                $mStart = sprintf('%s-%02d-01 00:00:00', $year, $m);
                $mEnd = date('Y-m-t 23:59:59', strtotime($mStart));
                $revenue[] = $this->sumRevenue($conn, $mStart, $mEnd);
                $orders[] = $this->countOrders($conn, $mStart, $mEnd);
            }
        }

        // --- Top khách hàng ---
        $topCustomers = $conn->prepare("
        SELECT 
            c.name AS customer_name,
            COUNT(o.id) AS total_orders,
            SUM(o.total_price) AS total_spent
        FROM customers c
        JOIN orders o ON o.customer_id = c.id
        WHERE o.create_at BETWEEN :start AND :end
          AND o.status <> 'canceled'
        GROUP BY c.id
        ORDER BY total_spent DESC
        LIMIT 5
    ");
        $topCustomers->execute([':start' => $start, ':end' => $end]);
        $topCustomers = $topCustomers->fetchAll(PDO::FETCH_OBJ);

        // --- Top sản phẩm ---
        $topProducts = $conn->prepare("
        SELECT 
            p.id, p.name, p.photo,
            SUM(od.number) AS total_quantity,
            SUM(od.number * od.price) AS total_revenue
        FROM orderdetails od
        JOIN products p ON p.id = od.product_id
        JOIN orders o ON o.id = od.order_id
        WHERE o.create_at BETWEEN :start AND :end
          AND o.status <> 'canceled'
        GROUP BY p.id
        ORDER BY total_quantity DESC
        LIMIT 5
    ");
        $topProducts->execute([':start' => $start, ':end' => $end]);
        $topProducts = $topProducts->fetchAll(PDO::FETCH_OBJ);

        // --- Doanh số theo danh mục ---
        $categorySales = $conn->prepare("
        SELECT 
            c.name AS category_name,
            COALESCE(SUM(od.number), 0) AS total_sold
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id
        LEFT JOIN orderdetails od ON od.product_id = p.id
        LEFT JOIN orders o ON o.id = od.order_id
        WHERE (o.create_at BETWEEN :start AND :end OR o.id IS NULL)
          AND (o.status <> 'canceled' OR o.status IS NULL)
        GROUP BY c.id
        ORDER BY total_sold DESC
        LIMIT 7
    ");
        $categorySales->execute([':start' => $start, ':end' => $end]);
        $categorySales = $categorySales->fetchAll(PDO::FETCH_OBJ);

        return [
            "total_revenue" => round($stats['total_revenue'] ?? 0, 0),
            "total_orders" => (int)($stats['total_orders'] ?? 0),
            "revenue" => $revenue,
            "orders" => $orders,
            "top_customers" => $topCustomers,
            "top_products" => $topProducts,
            "category_sales" => $categorySales,
            "date_range" => ['start' => $start, 'end' => $end]
        ];
    }

    // Tính tổng doanh thu trong khoảng thời gian
    private function sumRevenue($conn, $start, $end)
    {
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
        return round($row['revenue'] ?? 0, 0);
    }

    // Đếm số đơn hàng trong khoảng thời gian
    private function countOrders($conn, $start, $end)
    {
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
        return (int)($row['total_orders'] ?? 0);
    }
}

<?php
trait OrdersModel
{
    // Lấy danh sách đơn hàng, phân trang + tìm kiếm theo tên khách hàng
    public function modelRead($recordPerPage, $status = 'all')
    {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $page = isset($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;
        $conn = Connection::getInstance();

        $sql = "SELECT 
                orders.*, 
                customers.name AS customer_name, 
                coupons.code AS coupon_code,
                coupons.discount_percent
            FROM orders
            INNER JOIN customers ON orders.customer_id = customers.id
            LEFT JOIN coupons ON coupons.id = orders.coupon_id
            WHERE customers.name LIKE :key";

        if ($status != 'all') {
            $sql .= " AND orders.status = :status";
        }

        $sql .= " ORDER BY orders.id DESC LIMIT :from, :recordPerPage";

        $stmt = $conn->prepare($sql);
        $searchKey = "%$key%";
        $stmt->bindParam(':key', $searchKey, PDO::PARAM_STR);
        if ($status != 'all') {
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        }

        // ✅ ép kiểu int trước khi bind
        $stmt->bindValue(':from', (int)$from, PDO::PARAM_INT);
        $stmt->bindValue(':recordPerPage', (int)$recordPerPage, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }



    public function modelTotal($status = 'all')
    {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $conn = Connection::getInstance();

        $sql = "SELECT orders.*, 
               customers.name AS customer_name, 
               coupons.code AS coupon_code, 
               coupons.discount_percent AS discount_percent
        FROM orders
        INNER JOIN customers ON orders.customer_id = customers.id
        LEFT JOIN coupons ON coupons.id = orders.coupon_id
        WHERE customers.name LIKE :key";


        if ($status != 'all') {
            $sql .= " AND orders.status = :status";
        }

        $stmt = $conn->prepare($sql);
        $searchKey = "%$key%";
        $stmt->bindParam(':key', $searchKey, PDO::PARAM_STR);
        if ($status != 'all') {
            $stmt->bindParam(':status', $status, PDO::PARAM_STR); // ⚠️ cũng là chuỗi
        }
        $stmt->execute();

        return $stmt->rowCount();
    }

    public function modelUpdateStatus($id, $status)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
        $stmt->bindParam(":status", $status, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    }


    public function modelCountOrdersByStatus($status)
    {
        $conn = Connection::getInstance();

        // Nếu muốn đếm tất cả thì trả về tổng số đơn hàng
        if ($status == 'all') {
            $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM orders");
        } else {
            $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM orders WHERE status = :status");
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return $result ? $result->count : 0;
    }

    // Lấy 1 đơn hàng
    public function modelGetOrders($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
        SELECT 
            orders.*, 
            coupons.code AS coupon_code, 
            coupons.discount_percent AS discount_percent
        FROM orders
        LEFT JOIN coupons ON orders.coupon_id = coupons.id
        WHERE orders.id = :id
    ");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }


    // Lấy thông tin khách hàng
    public function modelGetCustomers($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("SELECT * FROM customers WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy thông tin sản phẩm
    public function modelGetProducts($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }



    // Lấy danh sách sản phẩm trong đơn hàng
    public function modelListOrderDetails($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("SELECT * FROM orderdetails WHERE order_id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function modelTotalOrder($order_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT SUM(price * number) AS total FROM orderdetails WHERE order_id = $order_id");
        $result = $query->fetch();
        return isset($result->total) ? $result->total : 0;
    }
    // Duyệt yêu cầu hoàn hàng
    public function modelApproveReturn($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
        UPDATE orders 
        SET 
            return_status = 'approved',
            status = 'returned'
        WHERE id = :id
    ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Từ chối yêu cầu hoàn hàng
    public function modelRejectReturn($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
        UPDATE orders 
        SET 
            return_status = 'rejected'
        WHERE id = :id
    ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}

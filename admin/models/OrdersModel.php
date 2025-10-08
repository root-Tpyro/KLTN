<?php
trait OrdersModel
{
    // Lấy danh sách đơn hàng, phân trang + tìm kiếm theo tên khách hàng
    public function modelRead($recordPerPage)
    {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $page = isset($_GET["p"]) && $_GET["p"] > 0 ? $_GET["p"] - 1 : 0;
        $from = $page * $recordPerPage;

        $conn = Connection::getInstance();

        if ($key != "") {
            $stmt = $conn->prepare("
                SELECT orders.* 
                FROM orders
                INNER JOIN customers ON orders.customer_id = customers.id
                WHERE customers.name LIKE :key
                ORDER BY orders.id DESC
                LIMIT :from, :recordPerPage
            ");
            $searchKey = "%$key%";
            $stmt->bindParam(':key', $searchKey, PDO::PARAM_STR);
            $stmt->bindParam(':from', $from, PDO::PARAM_INT);
            $stmt->bindParam(':recordPerPage', $recordPerPage, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } else {
            $stmt = $conn->prepare("
                SELECT * FROM orders
                ORDER BY id DESC
                LIMIT :from, :recordPerPage
            ");
            $stmt->bindParam(':from', $from, PDO::PARAM_INT);
            $stmt->bindParam(':recordPerPage', $recordPerPage, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }
    }

    // Tính tổng số đơn hàng (dùng cho phân trang)
    public function modelTotal()
    {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $conn = Connection::getInstance();

        if ($key != "") {
            $stmt = $conn->prepare("
                SELECT orders.id 
                FROM orders
                INNER JOIN customers ON orders.customer_id = customers.id
                WHERE customers.name LIKE :key
            ");
            $searchKey = "%$key%";
            $stmt->bindParam(':key', $searchKey, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->rowCount();
        } else {
            $stmt = $conn->prepare("SELECT id FROM orders");
            $stmt->execute();
            return $stmt->rowCount();
        }
    }

    // Lấy 1 đơn hàng
    public function modelGetOrders($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = :id");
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

    // Xác nhận đã giao hàng
    public function modelDelivery($id)
    {
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("UPDATE orders SET status = 1 WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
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
}

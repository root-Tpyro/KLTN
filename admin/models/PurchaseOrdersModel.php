<?php
trait PurchaseOrdersModel
{
    // ======================
    //  ĐỌC DỮ LIỆU PHÂN TRANG
    // ======================
    public function modelRead($recordPerPage)
    {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $page = (isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0) ? ((int)$_GET["page"] - 1) : 0;
        $from = intval($page * $recordPerPage);
        $recordPerPage = intval($recordPerPage);

        $conn = Connection::getInstance();

        if ($key !== "") {
            $query = $conn->prepare("
                SELECT po.*, s.supplier_name 
                FROM purchase_orders po
                JOIN suppliers s ON s.id = po.supplier_id
                WHERE s.supplier_name LIKE :key
                ORDER BY po.id DESC
                LIMIT $from, $recordPerPage
            ");
            $query->execute([":key" => "%$key%"]);
        } else {
            $query = $conn->query("
                SELECT po.*, s.supplier_name 
                FROM purchase_orders po
                JOIN suppliers s ON s.id = po.supplier_id
                ORDER BY po.id DESC
                LIMIT $from, $recordPerPage
            ");
        }

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // ======================
    //  ĐẾM TỔNG BẢN GHI
    // ======================
    public function modelTotal()
    {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $conn = Connection::getInstance();

        if ($key !== "") {
            $query = $conn->prepare("
                SELECT po.id 
                FROM purchase_orders po
                JOIN suppliers s ON s.id = po.supplier_id
                WHERE s.supplier_name LIKE :key
            ");
            $query->execute([":key" => "%$key%"]);
        } else {
            $query = $conn->query("SELECT id FROM purchase_orders");
        }

        return $query->rowCount();
    }

    // ======================
    //  LẤY 1 PHIẾU NHẬP
    // ======================
    public function modelGetRecord(int $id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM purchase_orders WHERE id = :id");
        $query->execute([":id" => $id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // ======================
    //  LẤY CHI TIẾT SẢN PHẨM TRONG PHIẾU NHẬP
    // ======================
    public function getOrderDetails(int $order_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT d.*, p.name 
            FROM purchase_order_details d
            JOIN products p ON p.id = d.product_id
            WHERE d.order_id = :order_id
        ");
        $query->execute([":order_id" => $order_id]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // ======================
    //  TẠO PHIẾU NHẬP MỚI (NHIỀU SẢN PHẨM)
    // ======================
    public function modelCreate()
    {
        $conn = Connection::getInstance();

        $supplier_id = isset($_POST["supplier_id"]) ? (int)$_POST["supplier_id"] : 0;
        $notes = $_POST["notes"] ?? "";
        $payment_status = $_POST["payment_status"] ?? "Chưa thanh toán";

        // 🔹 Bước 1: tạo phiếu nhập tổng
        $insertOrder = $conn->prepare("
            INSERT INTO purchase_orders (supplier_id, total_amount, payment_status, notes, import_date, created_at)
            VALUES (:supplier_id, :total, :status, :notes, NOW(), NOW())
        ");
        $insertOrder->execute([
            ":supplier_id" => $supplier_id,
            ":total" => 0,
            ":status" => $payment_status,
            ":notes" => $notes
        ]);

        $order_id = (int)$conn->lastInsertId();
        $total = 0.0;

        // 🔹 Bước 2: xử lý chi tiết sản phẩm (chỉ lấy sản phẩm thuộc supplier đó)
        if (!empty($_POST["products"]) && is_array($_POST["products"])) {
            foreach ($_POST["products"] as $product) {
                $pid = isset($product["product_id"]) ? (int)$product["product_id"] : 0;
                $qty = isset($product["quantity"]) ? (int)$product["quantity"] : 0;
                $price = isset($product["unit_price"]) ? (float)$product["unit_price"] : 0.0;

                if ($pid <= 0 || $qty <= 0) continue;

                // ✅ Kiểm tra sản phẩm có thuộc nhà cung cấp này không
                $check = $conn->prepare("
                    SELECT COUNT(*) AS count 
                    FROM supplier_products 
                    WHERE supplier_id = :sid AND product_id = :pid
                ");
                $check->execute([":sid" => $supplier_id, ":pid" => $pid]);
                $valid = $check->fetch(PDO::FETCH_OBJ);
                if (!$valid || $valid->count == 0) continue; // bỏ qua nếu không hợp lệ

                $subtotal = $qty * $price;
                $total += $subtotal;

                // ➕ Thêm chi tiết phiếu nhập
                $detail = $conn->prepare("
                    INSERT INTO purchase_order_details (order_id, product_id, quantity, unit_price)
                    VALUES (:order_id, :product_id, :quantity, :unit_price)
                ");
                $detail->execute([
                    ":order_id" => $order_id,
                    ":product_id" => $pid,
                    ":quantity" => $qty,
                    ":unit_price" => $price
                ]);

                // 🔁 Cập nhật tồn kho & giá nhập
                $update = $conn->prepare("
                    UPDATE products 
                    SET stock = stock + :quantity, import_price = :unit_price 
                    WHERE id = :product_id
                ");
                $update->execute([
                    ":quantity" => $qty,
                    ":unit_price" => $price,
                    ":product_id" => $pid
                ]);
            }
        }

        // 🔹 Bước 3: cập nhật tổng tiền phiếu nhập
        $updateTotal = $conn->prepare("
            UPDATE purchase_orders SET total_amount = :total WHERE id = :order_id
        ");
        $updateTotal->execute([
            ":total" => $total,
            ":order_id" => $order_id
        ]);
    }

    // ======================
    //  XÓA PHIẾU NHẬP
    // ======================
    public function modelDelete(int $id)
    {
        $conn = Connection::getInstance();

        // Lấy chi tiết để trừ tồn kho
        $details = $this->getOrderDetails($id);
        foreach ($details as $item) {
            $stmt = $conn->prepare("
                UPDATE products SET stock = stock - :qty WHERE id = :pid
            ");
            $stmt->execute([
                ":qty" => $item->quantity,
                ":pid" => $item->product_id
            ]);
        }

        // Xóa chi tiết & phiếu nhập
        $deleteDetails = $conn->prepare("DELETE FROM purchase_order_details WHERE order_id = :order_id");
        $deleteDetails->execute([":order_id" => $id]);

        $deleteOrder = $conn->prepare("DELETE FROM purchase_orders WHERE id = :order_id");
        $deleteOrder->execute([":order_id" => $id]);
    }

    // ======================
    //  LẤY DANH SÁCH NHÀ CUNG CẤP
    // ======================
    public function listSuppliers()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name ASC");
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // ======================
    //  LẤY DANH SÁCH SẢN PHẨM THEO NHÀ CUNG CẤP
    // ======================
    public function listProductsBySupplier(int $supplier_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT p.id, p.name, p.import_price 
            FROM products p
            JOIN supplier_products sp ON sp.product_id = p.id
            WHERE sp.supplier_id = :supplier_id
            ORDER BY p.name ASC
        ");
        $query->execute([":supplier_id" => $supplier_id]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // ======================
    //  LẤY TÊN NHÀ CUNG CẤP
    // ======================
    public function getSupplierName(int $supplier_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT supplier_name FROM suppliers WHERE id = :supplier_id
        ");
        $query->execute([":supplier_id" => $supplier_id]);
        $record = $query->fetch(PDO::FETCH_OBJ);
        return $record ? $record->supplier_name : "Không xác định";
    }
}
?>

<?php
trait PurchaseOrdersModel
{
    // ======================
    //  ĐỌC DỮ LIỆU PHÂN TRANG
    // ======================
    public function modelRead($recordPerPage)
    {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;

        $conn = Connection::getInstance();

        if ($key != "") {
            $query = $conn->prepare("
                SELECT po.* 
                FROM purchase_orders po
                JOIN suppliers s ON s.id = po.supplier_id
                WHERE s.supplier_name LIKE :key
                ORDER BY po.id DESC
                LIMIT $from, $recordPerPage
            ");
            $query->execute([":key" => "%$key%"]);
        } else {
            $query = $conn->query("SELECT * FROM purchase_orders ORDER BY id DESC LIMIT $from, $recordPerPage");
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

        if ($key != "") {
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
    //  LẤY 1 BẢN GHI
    // ======================
    public function modelGetRecord($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM purchase_orders WHERE id = :_id");
        $query->execute([":_id" => $id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // ======================
    //  THÊM MỚI PHIẾU NHẬP
    // ======================
    public function modelCreate()
    {
        $supplier_id = $_POST["supplier_id"];
        $product_id = $_POST["product_id"];
        $quantity = (int)$_POST["quantity"];
        $unit_price = (float)$_POST["unit_price"];
        $notes = $_POST["notes"] ?? "";
        $payment_status = $_POST["payment_status"] ?? "Chưa thanh toán";
        $total_price = $quantity * $unit_price;

        $conn = Connection::getInstance();

        // 1️⃣ Thêm phiếu nhập
        $query = $conn->prepare("
            INSERT INTO purchase_orders 
            (supplier_id, product_id, quantity, unit_price, total_price, import_date, payment_status, notes, created_at)
            VALUES (:_supplier_id, :_product_id, :_quantity, :_unit_price, :_total_price, NOW(), :_status, :_notes, NOW())
        ");
        $query->execute([
            ":_supplier_id" => $supplier_id,
            ":_product_id" => $product_id,
            ":_quantity" => $quantity,
            ":_unit_price" => $unit_price,
            ":_total_price" => $total_price,
            ":_status" => $payment_status,
            ":_notes" => $notes
        ]);

        // 2️⃣ Cập nhật tồn kho sản phẩm (cộng thêm)
        $updateStock = $conn->prepare("UPDATE products SET stock = stock + :qty WHERE id = :pid");
        $updateStock->execute([
            ":qty" => $quantity,
            ":pid" => $product_id
        ]);
    }

    // ======================
    //  CẬP NHẬT PHIẾU NHẬP
    // ======================
    public function modelUpdate()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $supplier_id = $_POST["supplier_id"];
        $product_id = $_POST["product_id"];
        $quantity = (int)$_POST["quantity"];
        $unit_price = (float)$_POST["unit_price"];
        $notes = $_POST["notes"] ?? "";
        $payment_status = $_POST["payment_status"] ?? "Chưa thanh toán";
        $total_price = $quantity * $unit_price;

        $conn = Connection::getInstance();

        // 1️⃣ Lấy dữ liệu cũ để tính chênh lệch tồn kho
        $old = $conn->prepare("SELECT product_id, quantity FROM purchase_orders WHERE id = :_id");
        $old->execute([":_id" => $id]);
        $oldRecord = $old->fetch(PDO::FETCH_ASSOC);

        if ($oldRecord) {
            // Nếu đổi sản phẩm
            if ($oldRecord["product_id"] != $product_id) {
                // Trừ tồn kho sản phẩm cũ
                $stmt1 = $conn->prepare("UPDATE products SET stock = stock - :qty WHERE id = :pid");
                $stmt1->execute([":qty" => $oldRecord["quantity"], ":pid" => $oldRecord["product_id"]]);

                // Cộng tồn kho sản phẩm mới
                $stmt2 = $conn->prepare("UPDATE products SET stock = stock + :qty WHERE id = :pid");
                $stmt2->execute([":qty" => $quantity, ":pid" => $product_id]);
            } else {
                // Cùng sản phẩm → cập nhật chênh lệch
                $diff = $quantity - $oldRecord["quantity"];
                if ($diff != 0) {
                    $stmt = $conn->prepare("UPDATE products SET stock = stock + :diff WHERE id = :pid");
                    $stmt->execute([":diff" => $diff, ":pid" => $product_id]);
                }
            }
        }

        // 2️⃣ Cập nhật phiếu nhập
        $query = $conn->prepare("
            UPDATE purchase_orders SET 
                supplier_id = :_supplier_id, 
                product_id = :_product_id, 
                quantity = :_quantity, 
                unit_price = :_unit_price, 
                total_price = :_total_price,
                payment_status = :_status,
                notes = :_notes
            WHERE id = :_id
        ");
        $query->execute([
            ":_supplier_id" => $supplier_id,
            ":_product_id" => $product_id,
            ":_quantity" => $quantity,
            ":_unit_price" => $unit_price,
            ":_total_price" => $total_price,
            ":_status" => $payment_status,
            ":_notes" => $notes,
            ":_id" => $id
        ]);
    }

    // ======================
    //  XÓA PHIẾU NHẬP
    // ======================
    public function modelDelete($id)
    {
        $conn = Connection::getInstance();

        // 1️⃣ Lấy thông tin trước khi xóa để cập nhật lại tồn kho
        $query = $conn->prepare("SELECT product_id, quantity FROM purchase_orders WHERE id = :_id");
        $query->execute([":_id" => $id]);
        $record = $query->fetch(PDO::FETCH_ASSOC);

        if ($record) {
            // Trừ lại tồn kho sản phẩm
            $updateStock = $conn->prepare("UPDATE products SET stock = stock - :qty WHERE id = :pid");
            $updateStock->execute([
                ":qty" => $record["quantity"],
                ":pid" => $record["product_id"]
            ]);
        }

        // 2️⃣ Xóa phiếu nhập
        $delete = $conn->prepare("DELETE FROM purchase_orders WHERE id = :_id");
        $delete->execute([":_id" => $id]);
    }

    // ======================
    //  LẤY TÊN NHÀ CUNG CẤP
    // ======================
    public function getSupplierName($supplier_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT supplier_name FROM suppliers WHERE id = :_id");
        $query->execute([":_id" => $supplier_id]);
        $record = $query->fetch(PDO::FETCH_OBJ);
        return $record ? $record->supplier_name : "Không xác định";
    }

    // ======================
    //  LẤY TÊN SẢN PHẨM
    // ======================
    public function getProductName($product_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT name FROM products WHERE id = :_id");
        $query->execute([":_id" => $product_id]);
        $record = $query->fetch(PDO::FETCH_OBJ);
        return $record ? $record->name : "Không xác định";
    }

    // ======================
    //  DANH SÁCH NHÀ CUNG CẤP
    // ======================
    public function listSuppliers()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name ASC");
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // ======================
    //  DANH SÁCH SẢN PHẨM
    // ======================
    public function listProducts()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT id, name FROM products ORDER BY name ASC");
        return $query->fetchAll(PDO::FETCH_OBJ);
    }
}
?>

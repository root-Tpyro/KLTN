<?php
trait StockModel {

    // ============================
    //  READ + PAGINATION + SORT
    // ============================
    public function modelRead($recordPerPage) {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $sortColumn = isset($_GET["sort"]) ? $_GET["sort"] : "stock";
        $sortOrder = isset($_GET["order"]) ? strtoupper($_GET["order"]) : "DESC"; // mặc định DESC
        $page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;

        $conn = Connection::getInstance();

        // Kiểm tra cột sắp xếp hợp lệ
        $allowedSort = ["name", "import_price", "stock"];
        if (!in_array($sortColumn, $allowedSort)) $sortColumn = "stock";
        $sortOrder = $sortOrder === "ASC" ? "ASC" : "DESC";

        $sql = "
            SELECT p.id, p.name, p.import_price, p.stock, p.photo, s.supplier_name
            FROM products p
            LEFT JOIN supplier_products sp ON sp.product_id = p.id
            LEFT JOIN suppliers s ON s.id = sp.supplier_id
        ";

        if ($key != "") {
            $sql .= " WHERE p.name LIKE :key ";
            $sql .= " ORDER BY $sortColumn $sortOrder LIMIT $from, $recordPerPage";
            $query = $conn->prepare($sql);
            $query->execute([":key" => "%$key%"]);
        } else {
            $sql .= " ORDER BY $sortColumn $sortOrder LIMIT $from, $recordPerPage";
            $query = $conn->query($sql);
        }

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // ============================
    //  COUNT TOTAL RECORDS
    // ============================
    public function modelTotal() {
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
        $conn = Connection::getInstance();

        if ($key != "") {
            $query = $conn->prepare("
                SELECT p.id
                FROM products p
                LEFT JOIN supplier_products sp ON sp.product_id = p.id
                LEFT JOIN suppliers s ON s.id = sp.supplier_id
                WHERE p.name LIKE :key
            ");
            $query->execute([":key" => "%$key%"]);
        } else {
            $query = $conn->query("SELECT id FROM products");
        }

        return $query->rowCount();
    }

    // ============================
    //  GET 1 PRODUCT
    // ============================
    public function modelGetRecord($id) {
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT p.*, s.supplier_name
            FROM products p
            LEFT JOIN supplier_products sp ON sp.product_id = p.id
            LEFT JOIN suppliers s ON s.id = sp.supplier_id
            WHERE p.id = :id
        ");
        $query->execute([":id" => $id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // ============================
    //  LIST SUPPLIERS
    // ============================
    public function modelListSuppliers() {
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT id, supplier_name FROM suppliers ORDER BY supplier_name ASC");
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // ============================
    //  GET SUPPLIER OF A PRODUCT
    // ============================
    public function modelGetSupplierByProduct($product_id) {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT supplier_id FROM supplier_products WHERE product_id = :pid LIMIT 1");
        $query->execute([":pid" => $product_id]);
        $record = $query->fetch(PDO::FETCH_OBJ);
        return $record ? $record->supplier_id : 0;
    }
}
?>

<?php 
trait FlashSalesModel {

    // =====================================
    // READ LIST (ADMIN) + PAGINATION - ĐÃ SỬA LỖI LỌC NGÀY
    // =====================================
    public function modelRead($recordPerPage){
        $page = isset($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;

        $conn = Connection::getInstance();
        
        // Loại bỏ điều kiện lọc theo ngày để Admin có thể xem được tất cả các Flash Sale Item
        $query = $conn->query("
            SELECT fsi.*, p.name, p.photo 
            FROM flash_sales_items fsi
            JOIN products p ON p.id = fsi.product_id
            ORDER BY fsi.date DESC, fsi.slot_id ASC 
            LIMIT $from, $recordPerPage
        ");

        return $query->fetchAll();
    }

    // =====================================
    // MODEL TOTAL (ADMIN) - ĐÃ SỬA LỖI LỌC NGÀY
    // =====================================
    public function modelTotal(){
        $conn = Connection::getInstance();

        // Loại bỏ điều kiện lọc theo ngày
        $query = $conn->query("
            SELECT id FROM flash_sales_items 
        ");
        return $query->rowCount();
    }

    // =====================================
    // GET 1 FLASH SALE ITEM - ĐÃ DÙNG PREPARED STATEMENT
    // =====================================
    public function modelGetRecord($id){
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT * FROM flash_sales_items WHERE id = :id
        ");
        $query->execute([":id" => $id]);
        return $query->fetch();
    }

    // =====================================
    // GET SLOT LIST (3 khung giờ)
    // =====================================
    public function getSlots(){
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT * FROM flash_sales_slots ORDER BY id ASC");
        return $query->fetchAll();
    }

    // =====================================
    // GET SLOT - ĐÃ DÙNG PREPARED STATEMENT
    // =====================================
    public function getSlot($slot_id){
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM flash_sales_slots WHERE id = :slot_id");
        $query->execute([":slot_id" => $slot_id]);
        return $query->fetch();
    }

    // =====================================
    // CREATE FLASH SALE ITEM
    // =====================================
    public function modelCreate(){
        $conn = Connection::getInstance();

        $product_id = $_POST["product_id"];
        $slot_id = $_POST["slot_id"];
        $flash_price = $_POST["flash_price"];
        $qty_limit = isset($_POST["qty_limit"]) ? $_POST["qty_limit"] : 20;
        // KHUYẾN NGHỊ: Cần có ô nhập ngày cho Flash Sale thay vì dùng ngày hiện tại,
        // nhưng giữ nguyên logic cũ:
        $date = date("Y-m-d"); 

        // Đã sử dụng Prepared Statement
        $query = $conn->prepare("
            INSERT INTO flash_sales_items
            SET product_id = :product_id,
                slot_id = :slot_id,
                flash_price = :flash_price,
                qty_limit = :qty_limit,
                qty_sold = 0,
                date = :date,
                active = 1
        ");
        $query->execute([
            ":product_id" => $product_id,
            ":slot_id" => $slot_id,
            ":flash_price" => $flash_price,
            ":qty_limit" => $qty_limit,
            ":date" => $date
        ]);
    }

    // =====================================
    // UPDATE FLASH SALE ITEM
    // =====================================
    public function modelUpdate($id){
        $conn = Connection::getInstance();

        $product_id = $_POST["product_id"];
        $slot_id = $_POST["slot_id"];
        $flash_price = $_POST["flash_price"];
        $qty_limit = isset($_POST["qty_limit"]) ? $_POST["qty_limit"] : 20;

        // Đã sử dụng Prepared Statement
        $query = $conn->prepare("
            UPDATE flash_sales_items
            SET product_id = :product_id,
                slot_id = :slot_id,
                flash_price = :flash_price,
                qty_limit = :qty_limit
            WHERE id = :id
        ");

        $query->execute([
            ":product_id" => $product_id,
            ":slot_id" => $slot_id,
            ":flash_price" => $flash_price,
            ":qty_limit" => $qty_limit,
            ":id" => $id
        ]);
    }

    // =====================================
    // DELETE - ĐÃ DÙNG PREPARED STATEMENT
    // =====================================
    public function modelDelete($id){
        $conn = Connection::getInstance();
        $query = $conn->prepare("DELETE FROM flash_sales_items WHERE id = :id");
        $query->execute([":id" => $id]);
    }

    // =====================================
    // FRONTEND: LẤY SẢN PHẨM FLASH SALE THEO SLOT - ĐÃ DÙNG PREPARED STATEMENT
    // =====================================
    public function getProductsBySlot($slot_id){
        $conn = Connection::getInstance();
        $today = date("Y-m-d");

        // Đã sử dụng Prepared Statement cho $slot_id
        $query = $conn->prepare("
            SELECT fsi.*, p.name, p.photo, p.price
            FROM flash_sales_items fsi
            JOIN products p ON p.id = fsi.product_id
            WHERE fsi.slot_id = :slot_id
              AND fsi.date = :today
              AND fsi.active = 1
        ");

        $query->execute([
            ":slot_id" => $slot_id,
            ":today" => $today
        ]);

        return $query->fetchAll();
    }

    // =====================================
    // GET CURRENT SLOT (Dựa vào thời gian)
    // =====================================
    public function getCurrentSlot(){
        $conn = Connection::getInstance();
        $now = date("H:i:s");

        // Đã sử dụng Prepared Statement
        $query = $conn->prepare("
            SELECT * FROM flash_sales_slots 
            WHERE start_time <= :now AND end_time >= :now
            LIMIT 1
        ");
        $query->execute([":now" => $now]);
        return $query->fetch();
    }

    // =====================================
    // GET NEXT SLOT (để countdown)
    // =====================================
    public function getNextSlot(){
        $conn = Connection::getInstance();
        $now = date("H:i:s");

        // Đã sử dụng Prepared Statement
        $query = $conn->prepare("
            SELECT * FROM flash_sales_slots 
            WHERE start_time > :now
            ORDER BY start_time ASC
            LIMIT 1
        ");
        $query->execute([":now" => $now]);

        return $query->fetch();
    }

    // =====================================
    // CHECK SỐ LƯỢNG FLASH SALE TRƯỚC KHI MUA HÀNG - ĐÃ DÙNG PREPARED STATEMENT
    // =====================================
    public function checkLimit($product_id, $slot_id){
        $conn = Connection::getInstance();
        $today = date("Y-m-d");

        $query = $conn->prepare("
            SELECT qty_limit, qty_sold 
            FROM flash_sales_items
            WHERE product_id = :product_id
              AND slot_id = :slot_id
              AND date = :today
              AND active = 1
            LIMIT 1
        ");
        $query->execute([
            ":product_id" => $product_id,
            ":slot_id" => $slot_id,
            ":today" => $today
        ]);
        return $query->fetch();
    }

    // =====================================
    // GIẢM SỐ LƯỢNG FLASH SALE KHI ĐẶT HÀNG - ĐÃ DÙNG PREPARED STATEMENT
    // =====================================
    public function reduceQty($product_id, $slot_id, $quantity){
        $conn = Connection::getInstance();
        $today = date("Y-m-d");

        $query = $conn->prepare("
            UPDATE flash_sales_items
            SET qty_sold = qty_sold + :quantity
            WHERE product_id = :product_id
              AND slot_id = :slot_id
              AND date = :today
              AND active = 1
        ");

        $query->execute([
            ":quantity" => $quantity,
            ":product_id" => $product_id,
            ":slot_id" => $slot_id,
            ":today" => $today
        ]);
    }

}
?>
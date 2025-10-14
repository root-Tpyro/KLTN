<?php
trait CouponsModel
{
    // Lấy danh sách mã giảm giá có phân trang
    public function modelRead($recordPerPage)
    {
        $page = isset($_GET["page"]) && is_numeric($_GET["page"]) && $_GET["page"] > 0 ? $_GET["page"] - 1 : 0;
        $from = $page * $recordPerPage;
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT * FROM coupons ORDER BY id DESC LIMIT $from, $recordPerPage");
        return $query->fetchAll();
    }

    // Tính tổng số bản ghi
    public function modelTotal()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT id FROM coupons");
        return $query->rowCount();
    }

    // Lấy 1 bản ghi theo ID
    public function modelGetRecord($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM coupons WHERE id = :id");
        $query->execute([":id" => $id]);
        return $query->fetch();
    }

    // Cập nhật mã giảm giá
    public function modelUpdate($id)
    {
        $code = $_POST["code"];
        $discount_percent = $_POST["discount_percent"];
        $total_uses = $_POST["total_uses"];
        $start_at = $_POST["start_at"];
        $end_at = $_POST["end_at"];
        $active = isset($_POST["active"]) ? 1 : 0;

        $conn = Connection::getInstance();

        // Lấy bản ghi cũ
        $query = $conn->query("SELECT used_count, total_uses FROM coupons WHERE id = $id");
        $old = $query->fetch(PDO::FETCH_OBJ);
        $used_count = $old->used_count;
        $old_total = $old->total_uses;

        // --- LOGIC CHÍNH ---
        // Nếu trước đó đã hết lượt (used_count >= old_total)
        // và giờ admin tăng tổng lượt mới -> reset lại used_count = 0
        if ($used_count >= $old_total && $total_uses > $old_total) {
            $used_count = 0;
        }

        // Nếu admin giảm tổng lượt nhỏ hơn số đã dùng -> thu hẹp lại cho hợp lý
        if ($total_uses < $used_count) {
            $used_count = $total_uses;
        }

        // Cập nhật vào database
        $query = $conn->prepare("UPDATE coupons SET 
        code = :code, 
        discount_percent = :discount_percent,
        total_uses = :total_uses,
        used_count = :used_count,
        start_at = :start_at,
        end_at = :end_at,
        active = :active
        WHERE id = :id
    ");
        $query->execute([
            "code" => $code,
            "discount_percent" => $discount_percent,
            "total_uses" => $total_uses,
            "used_count" => $used_count,
            "start_at" => $start_at,
            "end_at" => $end_at,
            "active" => $active,
            "id" => $id
        ]);
    }


    public function modelCreate()
    {
        $code = $_POST["code"];
        $discount_percent = $_POST["discount_percent"];
        $end_at = $_POST["end_at"] ?? null;
        $total_uses = $_POST["total_uses"] ?? 0;
        $active = isset($_POST["active"]) ? (int)$_POST["active"] : 0;


        // ✅ Tự động lấy thời điểm hiện tại làm ngày bắt đầu
        $start_at = date('Y-m-d H:i:s');

        // ✅ Khi tạo mới, lượt sử dụng luôn là 0
        $used_count = 0;

        $conn = Connection::getInstance();
        $query = $conn->prepare("
        INSERT INTO coupons (code, discount_percent, start_at, end_at, total_uses, used_count, active)
        VALUES (:code, :discount_percent, :start_at, :end_at, :total_uses, :used_count, :active)
    ");
        $query->execute([
            ":code" => $code,
            ":discount_percent" => $discount_percent,
            ":start_at" => $start_at,
            ":end_at" => $end_at,
            ":total_uses" => $total_uses,
            ":used_count" => $used_count,
            ":active" => $active
        ]);
    }



    // Xóa mã giảm giá
    public function modelDelete($id)
    {
        $conn = Connection::getInstance();
        $conn->query("DELETE FROM coupons WHERE id = $id");
    }
}

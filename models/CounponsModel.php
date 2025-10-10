<?php
trait CouponModel
{
    // Kiểm tra mã giảm giá
    public function modelCheckCoupon($code)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM coupons WHERE code = :code LIMIT 1");
        $query->execute(["code" => $code]);
        $record = $query->fetch(PDO::FETCH_ASSOC);

        if (!$record)
            return ["success" => false, "message" => "❌ Mã giảm giá không tồn tại."];

        // Kiểm tra trạng thái hoạt động
        if ((int)$record["active"] !== 1)
            return ["success" => false, "message" => "⚠️ Mã này đã bị vô hiệu hóa."];

        // Kiểm tra thời gian hiệu lực
        $now = date("Y-m-d H:i:s");
        if ($record["start_at"] && $now < $record["start_at"])
            return ["success" => false, "message" => "⚠️ Mã chưa đến thời gian sử dụng."];

        if ($record["end_at"] && $now > $record["end_at"])
            return ["success" => false, "message" => "⚠️ Mã đã hết hạn."];

        // Kiểm tra số lượt dùng
        if ($record["total_uses"] > 0 && $record["used_count"] >= $record["total_uses"])
            return ["success" => false, "message" => "⚠️ Mã đã hết lượt sử dụng."];

        // Nếu hợp lệ, trả về dữ liệu chi tiết
        return [
            "success" => true,
            "data" => $record
        ];
    }

    // Cập nhật lượt dùng sau khi áp dụng thành công
    public function modelIncreaseUsed($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = :id");
        $query->execute(["id" => $id]);
    }
}

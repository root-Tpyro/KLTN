<?php
include "models/CouponModel.php";

class CouponController
{
    use CouponModel;

    public function apply()
    {
        header("Content-Type: application/json; charset=utf-8");

        $code = isset($_POST["code"]) ? trim($_POST["code"]) : "";

        // Nếu người dùng không nhập mã
        if ($code == "") {
            echo json_encode([
                "success" => true,
                "message" => "Không sử dụng mã giảm giá.",
                "discount_percent" => 0,
                "discount_value" => 0
            ]);
            return;
        }

        // Gọi model kiểm tra
        $result = $this->modelCheckCoupon($code);

        if (!$result["success"]) {
            echo json_encode($result);
            return;
        }

        $coupon = $result["data"];

        // Tính toán giảm giá dựa theo giỏ hàng hiện tại
        $total = isset($_SESSION["cart_total"]) ? $_SESSION["cart_total"] : 0;
        $discountPercent = (int)$coupon["discount_percent"];
        $discountValue = round($total * $discountPercent / 100);
        $finalTotal = max(0, $total - $discountValue);

        // Cập nhật lượt sử dụng
        $this->modelIncreaseUsed($coupon["id"]);

        // Lưu lại session để dùng khi đặt hàng
        $_SESSION["coupon_code"] = $coupon["code"];
        $_SESSION["coupon_discount"] = $discountValue;
        $_SESSION["final_total"] = $finalTotal;

        echo json_encode([
            "success" => true,
            "message" => "✅ Áp dụng mã giảm giá thành công!",
            "discount_percent" => $discountPercent,
            "discount_value" => number_format($discountValue, 0, ",", "."),
            "new_total" => number_format($finalTotal, 0, ",", ".")
        ]);
    }
}

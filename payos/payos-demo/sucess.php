<?php
$orderCode = $_GET['orderCode'] ?? '';
$status = $_GET['status'] ?? '';  // Thông báo trạng thái thanh toán
$amount = $_GET['amount'] ?? 0;

if ($status === 'SUCCESS') {
    echo "Thanh toán thành công cho đơn hàng $orderCode với số tiền $amount VND.";
    // Cập nhật cơ sở dữ liệu hoặc thực hiện hành động khác
} else {
    echo "Thanh toán thất bại cho đơn hàng $orderCode.";
}

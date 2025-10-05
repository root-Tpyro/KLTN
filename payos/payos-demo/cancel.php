<?php
header('Content-Type: application/json');

// Trả về một JSON đơn giản để báo hủy đơn hàng
echo json_encode([
    'status' => 'cancelled',
    'message' => 'Bạn đã hủy giao dịch thanh toán.'
]);
exit;

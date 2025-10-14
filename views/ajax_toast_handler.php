<?php
header('Content-Type: application/json; charset=utf-8');

$code = trim($_POST['coupon'] ?? '');

if ($code === '') {
    echo json_encode([
        'type' => 'error',
        'message' => 'Vui lòng nhập mã giảm giá!'
    ]);
    exit;
}

if (strcasecmp($code, 'GIAM50') === 0) {
    echo json_encode([
        'type' => 'success',
        'message' => 'Áp dụng mã GIAM50 thành công '
    ]);
} else {
    echo json_encode([
        'type' => 'warning',
        'message' => 'Mã giảm giá không hợp lệ ⚠️'
    ]);
}

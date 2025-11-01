<?php
session_start();

// Giả lập có thông báo (bạn có thể set từ nơi khác)
if (!isset($_SESSION['toast_message'])) {
    $_SESSION['toast_message'] = "Cập nhật thành công!";
}

// Lấy thông báo và xoá sau khi hiển thị
$toastMessage = $_SESSION['toast_message'] ?? null;
unset($_SESSION['toast_message']);
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test Toast</title>
</head>

<body>
    <!-- Gán dữ liệu từ PHP sang JS -->
    <script>
        window.toastMessage = <?= json_encode($toastMessage); ?>;
    </script>

    <!-- Div để React render toast -->
    <div id="toast-root"></div>

    <!-- Gọi file JS đã build -->
    <script type="module" src="/KLTN/vite-project/dist/assets/index-DbYymmFw.js"></script>
</body>

</html>
<?php $this->layoutPath = "LayoutTTrong.php"; ?>

<style>
    body {
        background: #fff;
        /* nền trắng tinh */
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Arial, sans-serif;
    }

    .verify-wrapper {
        min-height: 80vh;
        /* hoặc 100vh nếu muốn giữa tuyệt đối */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .verify-card {
        background: #fff;
        padding: 50px 40px;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        text-align: center;
        width: 90%;
        max-width: 500px;
        border-top: 6px solid #e91e63;
        position: relative;
        transition: 0.3s ease;
    }

    .verify-icon {
        font-size: 85px;
        margin-bottom: 15px;
        display: inline-block;
    }

    .verify-success {
        color: #28a745;
    }

    .verify-fail {
        color: #e91e63;
    }

    .verify-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 10px;
        letter-spacing: 0.5px;
    }

    .verify-message {
        font-size: 17px;
        color: #555;
        margin-bottom: 35px;
        line-height: 1.6;
    }

    .btn-main {
        background-color: #000;
        color: #fff;
        padding: 12px 35px;
        font-size: 16px;
        border-radius: 30px;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s ease;
        font-weight: 600;
    }

    .btn-main:hover {
        background-color: #333;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .btn-outline {
        background-color: transparent;
        border: 2px solid #000;
        color: #000;
        padding: 10px 30px;
        font-size: 16px;
        border-radius: 30px;
        text-decoration: none;
        transition: 0.3s ease;
        font-weight: 600;
        display: inline-block;
        margin-top: 15px;
    }

    .btn-outline:hover {
        background-color: #000;
        color: #fff;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .brand-text {
        margin-top: 40px;
        font-size: 13px;
        color: #999;
    }
</style>
<div class="verify-wrapper">
    <div class="verify-card">
        <?php
        $message = $_SESSION["verify_message"] ?? "";
        $isSuccess = strpos($message, '✅') !== false;
        unset($_SESSION["verify_message"]);
        ?>

        <div class="verify-icon <?= $isSuccess ? 'verify-success' : 'verify-fail' ?>">
            <?= $isSuccess ? '✔️' : '❌' ?>
        </div>

        <?php if ($isSuccess): ?>
            <div class="verify-title verify-success">Xác minh tài khoản thành công!</div>
            <p class="verify-message">
                Chúc mừng bạn đã kích hoạt tài khoản thành công tại <b>AB Beauty World</b> 💖<br>
                Giờ đây bạn có thể đăng nhập và khám phá những ưu đãi đặc biệt, sản phẩm chính hãng và trải nghiệm mua sắm tuyệt vời dành riêng cho bạn.
            </p>
            <a href="index.php?controller=account&action=login" class="btn-main">Đăng nhập ngay</a>
            <div class="brand-text">Cảm ơn bạn đã đồng hành cùng AB Beauty World 🌷</div>

        <?php else: ?>
            <div class="verify-title verify-fail">Xác minh thất bại</div>
            <p class="verify-message">
                Rất tiếc, liên kết xác minh không hợp lệ hoặc tài khoản của bạn đã được xác nhận trước đó.<br>
                Nếu bạn gặp sự cố, hãy thử đăng nhập hoặc liên hệ với đội ngũ hỗ trợ để được giúp đỡ.
            </p>
            <a href="index.php" class="btn-main">Quay lại trang chủ</a>
            <a href="index.php?controller=account&action=login" class="btn-outline">Thử đăng nhập</a>
            <div class="brand-text">AB Beauty World – Nơi tôn vinh vẻ đẹp tự nhiên 💕</div>
        <?php endif; ?>
    </div>
</div>
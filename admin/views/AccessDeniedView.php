<?php
$this->layoutPath = "Layout.php";
?>

<style>
    .access-denied {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 40px 30px;
        text-align: center;
        margin: 60px auto;
        max-width: 600px;
        color: #1E293B;
        animation: fadeIn 0.4s ease-in-out;
    }

    .access-denied .icon {
        font-size: 48px;
        color: #EF4444;
        margin-bottom: 16px;
    }

    .access-denied h2 {
        font-size: 24px;
        font-weight: 700;
        color: #EF4444;
        margin-bottom: 8px;
    }

    .access-denied p {
        font-size: 15px;
        color: #6B7280;
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .access-denied a {
        display: inline-block;
        background: #F8E21C;
        color: #111;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .access-denied a:hover {
        background: #e0cb12;
        transform: translateY(-2px);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="access-denied">
    <div class="icon">
        <i class="fas fa-ban"></i>
    </div>
    <h2>Không đủ quyền truy cập</h2>
    <p>Bạn không có quyền sử dụng chức năng này.<br>
        Vui lòng liên hệ quản trị viên nếu bạn nghĩ đây là lỗi.</p>
    <a href="index.php">⬅ Quay lại trang chính</a>
</div>
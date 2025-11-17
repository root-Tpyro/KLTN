<?php
// Load layout
$this->layoutPath = "LayoutTTrong.php";
?>

<style>
    .forgot-container {
        margin: auto;
        width: 100%;
        max-width: 480px;
        background: #fff;
        padding: 35px 30px;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        text-align: center;
        animation: fadeIn 0.4s ease;
    }

    .forgot-container h2 {
        font-size: 22px;
        font-weight: bold;
        color: #111;
        margin-bottom: 15px;
    }

    .forgot-container p {
        font-size: 14px;
        color: #555;
        margin-bottom: 20px;
    }

    .forgot-container label {
        display: block;
        text-align: left;
        font-size: 14px;
        color: #333;
        margin-bottom: 6px;
    }

    .forgot-container input[type="email"] {
        width: 100%;
        padding: 10px 12px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 14px;
        margin-bottom: 15px;
        outline: none;
        transition: all 0.2s ease;
    }

    .forgot-container input:focus {
        border-color: #F8E21C;
        box-shadow: 0 0 0 3px rgba(248, 226, 28, 0.25);
    }

    .forgot-container button {
        width: 100%;
        padding: 12px;
        font-size: 15px;
        font-weight: bold;
        background: #292a2dff;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.25s ease;
    }

    .forgot-container button:hover {
        background: #F8E21C;
        color: #000;
    }

    .footer-text {
        margin-top: 20px;
        font-size: 14px;
        color: #64748b;
    }

    .footer-text a {
        color: #F8E21C;
        text-decoration: none;
    }

    .footer-text a:hover {
        text-decoration: underline;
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

<div class="forgot-container">
    <h2>Khôi phục mật khẩu</h2>
    <p>Nhập email của bạn để nhận liên kết đặt lại mật khẩu</p>
    <form method="post" action="index.php?controller=account&action=forgotPost">
        <label>Email</label>
        <input type="email" name="email" required placeholder="example@gmail.com">
        <button type="submit">Gửi yêu cầu</button>
    </form>
    <div class="footer-text">
        <a href="index.php?controller=account&action=login">Quay lại đăng nhập</a>
    </div>
</div>
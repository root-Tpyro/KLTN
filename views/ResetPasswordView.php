<?php
// Load layout
$this->layoutPath = "LayoutTTrong.php";
?>

<style>
    /* RESET & BASE */
    /*  */



    /* CARD */
    .reset-container {
        width: 100%;
        max-width: 480px;
        background: #fff;
        padding: 35px 30px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        text-align: center;
        animation: fadeIn 0.4s ease;
        margin: auto;
    }

    .reset-container h2 {
        font-size: 26px;
        color: #1e293b;
        margin-bottom: 15px;
    }

    .reset-container p {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 25px;
    }

    /* FORM */
    label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        color: #334155;
        text-align: left;
        font-weight: 500;
    }

    input[type="password"] {
        width: 100%;
        padding: 10px 14px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 15px;
        transition: all 0.2s ease;
    }

    input:focus {
        outline: none;
        border-color: #F8E21C;
        box-shadow: 0 0 0 3px rgba(248, 226, 28, 0.25);
    }

    button {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        font-weight: 500;
        background-color: #292a2dff;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.25s ease;
    }

    button:hover {
        background-color: #F8E21C;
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

    /* ANIMATION */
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

<div class="reset-container">
    <h2>Đặt lại mật khẩu</h2>
    <p>Nhập mật khẩu mới để cập nhật tài khoản của bạn</p>
    <form method="post" action="index.php?controller=account&action=resetPost">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

        <label>Mật khẩu mới</label>
        <input type="password" name="password" required placeholder="Nhập mật khẩu mới">

        <label>Nhập lại mật khẩu</label>
        <input type="password" name="password_confirm" required placeholder="Xác nhận mật khẩu">

        <button type="submit">Đặt mật khẩu mới</button>
    </form>

    <div class="footer-text">
        <a href="index.php?controller=account&action=login">Quay lại đăng nhập</a>
    </div>
</div>
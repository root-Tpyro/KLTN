<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng nhập</title>
  <style>
    /* ===== RESET & BASE ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', Arial, sans-serif;
      background: linear-gradient(135deg, #dbeafe, #eff6ff);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    /* ===== LOGIN CARD ===== */
    .login-card {
      background-color: #ffffff;
      padding: 40px 35px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 400px;
      animation: fadeIn 0.4s ease;
    }

    .login-card h2 {
      text-align: center;
      font-size: 26px;
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 25px;
    }

    /* ===== FORM ELEMENTS ===== */
    label {
      display: block;
      font-weight: 500;
      color: #334155;
      margin-bottom: 6px;
      font-size: 15px;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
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
      background-color: #292a2dff;
      color: white;
      padding: 10px;
      font-size: 16px;
      font-weight: 500;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 10px;
      transition: background-color 0.25s ease;
    }

    button:hover {
      background-color: #F8E21C;
    }

    .footer-text {
      text-align: center;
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

    /* ===== ANIMATION ===== */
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
</head>

<body>
  <div class="login-card">
    <h2>Đăng nhập</h2>
    <form method="post" action="index.php?controller=login&action=login">
      <div class="form-group">
        <label for="email">Địa chỉ Email</label>
        <input type="email" name="email" id="email" required autofocus>
      </div>

      <div class="form-group" style="margin-top: 15px;">
        <label for="password">Mật khẩu</label>
        <input type="password" name="password" id="password" required>
      </div>

      <button type="submit">Đăng nhập</button>
    </form>

    <p class="footer-text">
      Quên mật khẩu? <a href="index.php?controller=login&action=forgot">Khôi phục ngay</a>
    </p>

  </div>
</body>

</html>
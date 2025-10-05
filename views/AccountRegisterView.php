<?php
//load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>
<style>
  .register-container {
    display: flex;
    justify-content: center;
    margin-top: 50px;
    padding: 0 15px;
  }

  .register-form {
    width: 100%;
    max-width: 480px;
    /* khung giống login */
    background: #fff;
    padding: 30px;
    border: 1px solid #eee;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  }

  .title {
    text-align: center;
    font-weight: bold;
    font-size: 22px;
    text-transform: uppercase;
    margin-bottom: 25px;
    color: #111;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-group label {
    font-weight: normal;
    font-size: 14px;
    color: #333;
    display: block;
    margin-bottom: 6px;
  }

  .form-group label b#req {
    color: red;
    margin-left: 3px;
  }

  .input-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 3px;
    font-size: 14px;
    outline: none;
  }

  .input-control:focus {
    border-color: #999;
    box-shadow: none;
  }

  .button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: #333;
    border: none;
    border-radius: 3px;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    font-weight: bold;
  }

  .button:hover {
    background: #000;
  }

  .register-link {
    margin-top: 20px;
    font-size: 14px;
    text-align: center;
  }

  .register-link a {
    color: #007bff;
    font-weight: normal;
    /* bỏ chữ đậm */
    text-decoration: none;
  }

  .register-link a:hover {
    text-decoration: underline;
  }
</style>

<div class="template-customer">
  <?php if (isset($_GET["notify"]) && $_GET["notify"] == "exists"): ?>
    <p style="color:red; font-weight:bold;">Email đã tồn tại!</p>
  <?php elseif (isset($_GET["notify"]) && $_GET["notify"] == "checkmail"): ?>
    <p style="color:green; font-weight:bold;">Đăng ký thành công! Vui lòng kiểm tra email để xác minh tài khoản.</p>
  <?php endif; ?>

  <div class="register-container">
    <div class="register-form">
      <form method="post" action="index.php?controller=account&action=registerPost">
        <input name="__RequestVerificationToken" type="hidden" value="token_here" />

        <p class="title"><span>Đăng ký tài khoản</span></p>

        <!-- Họ tên -->
        <div class="form-group">
          <label>Họ và tên:</label>
          <input type="text" name="name" class="input-control" placeholder="Nhập họ và tên">
        </div>

        <!-- Email -->
        <div class="form-group">
          <label>Email:<b id="req">*</b></label>
          <input type="email" name="email" class="input-control" placeholder="Nhập email" required>
        </div>

        <!-- Địa chỉ -->
        <div class="form-group">
          <label>Địa chỉ:</label>
          <input type="text" name="address" class="input-control" placeholder="Nhập địa chỉ">
        </div>

        <!-- Điện thoại -->
        <div class="form-group">
          <label>Điện thoại:</label>
          <input type="text" name="phone" class="input-control" placeholder="Nhập số điện thoại">
        </div>

        <!-- Mật khẩu -->
        <div class="form-group">
          <label>Mật khẩu:<b id="req">*</b></label>
          <input type="password" name="password" class="input-control" placeholder="Nhập mật khẩu" required>
        </div>

        <!-- Nút đăng ký -->
        <input type="submit" class="button" value="Đăng ký">

        <!-- Link đăng nhập -->
        <p class="register-link">
          Bạn đã có tài khoản?
          <a href="index.php?controller=account&action=login">ĐĂNG NHẬP NGAY</a>
        </p>
      </form>
    </div>
  </div>
</div>

<?php
// Toast notification
$toastMessage = $_SESSION['toast_message'] ?? null;
$toastType = $_SESSION['toast_type'] ?? null;
unset($_SESSION['toast_message'], $_SESSION['toast_type']);
?>

<script>
  window.toastMessage = <?= json_encode($toastMessage) ?>;
  window.toastType = <?= json_encode($toastType) ?>;
</script>

<div id="toast-root"></div>
<script type="module" src="/MediaMart/vite-project/dist/assets/index-BnlVD72Y.js"></script>
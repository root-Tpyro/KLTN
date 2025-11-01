<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>

<style>
  .login-container {
    display: flex;
    justify-content: center;
    margin-top: 40px;
    padding: 0 15px;
  }

  .login-form {
    width: 100%;
    max-width: 480px;
    /* khung rộng hơn */
    background: #fff;
    padding: 30px;
    border: 1px solid #ddd;
    border-radius: 4px;
  }

  .title {
    text-align: center;
    font-weight: bold;
    font-size: 20px;
    /* chữ lớn hơn */
    text-transform: uppercase;
    margin-bottom: 25px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-group label {
    font-weight: bold;
    font-size: 14px;
    color: #333;
    display: block;
    margin-bottom: 6px;
    text-transform: uppercase;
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

  .remember-forgot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    margin-top: 8px;
  }

  .remember-forgot label {
    font-size: 13px;
    /* chữ nhỏ thường */
    font-weight: normal;
    text-transform: none;
    color: #333;
  }

  .remember-forgot input {
    margin-right: 5px;
  }

  .remember-forgot a {
    color: #007bff;
    font-size: 13px;
    text-decoration: none;
  }

  .remember-forgot a:hover {
    text-decoration: underline;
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

  .title {
    text-align: center;
    font-weight: bold;
    font-size: 22px;
    /* tiêu đề to hơn hẳn */
    text-transform: uppercase;
    margin-bottom: 25px;
    color: #111;
  }




  .form-group label {
    font-weight: normal;
    /* không đậm quá */
    font-size: 14px;
    /* nhỏ hơn title */
    color: #333;
    display: block;
    margin-bottom: 6px;
    text-transform: none;
    /* giữ đúng chữ thường, hoa */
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


<div class="container">
  <div class="main">
    <div class="template-customer">
      <?php if (isset($_GET["notify"]) && $_GET["notify"] == "success"): ?>
        <p style="color: green; font-weight: bold;">Đăng ký thành công, vui lòng đăng nhập</p>
      <?php endif; ?>

      <div class="login-container">
        <div class="login-form">
          <form method="post" action="index.php?controller=account&action=loginPost">
            <input name="__RequestVerificationToken" type="hidden" value="token_here" />

            <p class="title"><span>Đăng nhập tài khoản</span></p>

            <!-- Email -->
            <div class="form-group">
              <label>Email:<b id="req">*</b></label>
              <input type="email" class="input-control" name="email" placeholder="Email" required>
            </div>

            <!-- Password -->
            <div class="form-group">
              <label>Mật khẩu:<b id="req">*</b></label>
              <input type="password" class="input-control" name="password" placeholder="Mật khẩu" required>

              <div class="remember-forgot">
                <label>
                  <input type="checkbox" name="remember"> Nhớ mật khẩu
                </label>
                <a href="index.php?controller=account&action=forgot">Quên mật khẩu</a>
              </div>
            </div>

            <!-- Nút login -->
            <input type="submit" class="button" value="Đăng nhập">

            <!-- Đăng ký -->
            <p class="register-link">
              Bạn chưa có tài khoản?
              <a href="index.php?controller=account&action=register">ĐĂNG KÝ NGAY</a>
            </p>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$toastMessage = $_SESSION['toast_message'] ?? null;
$toastType = $_SESSION['toast_type'] ?? null;

// Xoá để không lặp lại khi reload
unset($_SESSION['toast_message'], $_SESSION['toast_type']);
?>
<script>
  window.toastMessage = <?= json_encode($toastMessage) ?>;
  window.toastType = <?= json_encode($toastType) ?>; // có thể là 'success', 'error', 'warning', ...
</script>

<div id="toast-root"></div>
<script type="module" src="/KLTN/vite-project/dist/assets/index-DbYymmFw.js"></script>

<script type="module" src="/KLTN/vite-project/dist/assets/index-DbYymmFw.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
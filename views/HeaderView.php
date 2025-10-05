<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
<style>
  /* =================== SEARCH BOX =================== */
  .my-search-box {
    position: relative;
    width: 100%;
    max-width: 530px;
    margin-bottom: 55px;
  }

  .my-search-input {
    width: 100%;
    height: 45px;
    padding: 0 60px 0 12px; /* chừa chỗ cho nút bên phải */
    border: 1px solid #000;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    box-sizing: border-box;
  }

  .my-search-input::placeholder {
    color: #9a9a9a;
    font-style: italic;
  }

  .my-search-btn {
    position: absolute;
    right: 4px;
    top: 50%;
    transform: translateY(-50%);
    height: 37px;
    width: 50px;
    background: #000;
    border: none;
    border-radius: 6px;
    color: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .my-search-btn i {
    font-size: 14px;
  }

  /* =================== HEADER =================== */
  html, body {
    margin: 0;
    padding: 0;
    width: 100%;
  }

  .mid-header {
    background-color: #080808;
    width: 100%;
    height: 140px;
  }

  .mid-header-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
    width: 100%;
  }

  .mid-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
  }

  .header-search {
    flex: 1;
  }

  .logo {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 140px;
  }

  .logo img {
    max-height: 100px;
    width: auto;
  }

  /* =================== HEADER RIGHT =================== */
  .header-right-vertical {
    display: flex;
    align-items: center;
    gap: 25px;
    position: relative;
    top: -20px;
  }

  .header-right-vertical .item a {
    display: flex;
    align-items: flex-start;
    gap: 6px;
    text-decoration: none;
    color: rgba(255, 215, 0, 0.8);
    font-size: 14px;
    transition: color 0.2s, opacity 0.2s;
  }

  .header-right-vertical .item a:hover {
    color: #FFD700;
    opacity: 1;
  }

  .header-right-vertical .item i {
    font-size: 18px;
    margin-top: 3px;
  }

  .cart-count {
    position: absolute;
    top: -5px;
    right: -10px;
    background: red;
    color: #fff;
    border-radius: 50%;
    font-size: 12px;
    padding: 2px 6px;
  }

  .account-text {
    display: flex;
    flex-direction: column;
    font-size: 13px;
    line-height: 1.3;
    text-align: left;
  }

  /* =================== BOTTOM HEADER =================== */
  .bottom-header {
    background: #F8E21C;
    border-top: 2px solid #000;
    border-bottom: 2px solid #000;
  }

  .container-custom {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
  }

  .main-nav {
    list-style: none;
    display: flex;
    margin: 0;
    padding: 0;
  }

  .main-nav li {
    position: relative;
  }

  .main-nav a {
    display: block;
    padding: 14px 18px;
    text-decoration: none;
    color: #000;
    font-weight: bold;
    font-size: 14px;
    text-transform: none;    /* bỏ viết hoa */
    font-family: 'Quicksand', sans-serif;
  }

 .main-nav > li:hover {
    background: #000;
  }

  .main-nav > li:hover > a {
    color: #F8E21C;
  }
  .main-nav > li > a {
    text-transform: uppercase;       /* full viết hoa */
    font-family: 'Quicksand', sans-serif;
    font-weight: bold;
  }

  /* =================== MEGA MENU =================== */
  .has-submenu {
    position: relative;
  }

  .has-submenu:hover .mega-menu {
    display: flex;
  }

  .mega-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 700px;
    background: #fff;
    border: 1px solid #ddd;
    z-index: 999;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
  }

  .mega-menu-left {
    flex: 1;
  }

  .mega-menu-left h4 {
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #000;
  }

  .mega-menu-left ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .mega-menu-left ul li {
    margin-bottom: 8px;
  }

  .mega-menu-left ul li a {
    color: #000 !important;  /* chữ đen */
    font-size: 13px;
    text-decoration: none;
    text-transform: none;    /* giữ nguyên chữ, không uppercase */
    font-family: 'Quicksand', sans-serif; /* font Quicksand */
  }

  .mega-menu-right {
    flex: 1;
    padding-left: 20px;
  }

  .mega-menu-right img {
    max-width: 100%;
    border-radius: 6px;
  }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<header id="header">

  <!-- top header -->


  <div class="mid-header">
    <div class="mid-header-container">
      <div class="mid-header-row">
        <div class="logo">
          <a href="index.php">
            <img src="assets/frontend/images/logo.png" alt="User" title="User">
          </a>
        </div>


        <div class="header-search">
          <div class="my-search-box">
            <input type="text" placeholder="Tìm sản phẩm bạn mong muốn..." class="my-search-input">
            <button type="submit" class="my-search-btn">
              <i class="fa fa-search"></i>
            </button>
          </div>
        </div>


        <?php
        $numberProduct = 0;
        if (isset($_SESSION["cart"])) {
          foreach ($_SESSION["cart"] as $product) {
            $numberProduct++;
          }
        }
        ?>
        <div class="header-right-vertical">
          <!-- Tài khoản -->
          <!-- Tài khoản -->
          <div class="item">
            <a href="index.php?controller=account&action=login" class="yellow-text account-link">
              <i class="fa fa-user"></i>
              <span class="account-text">
                Đăng nhập / Đăng ký<br>
                <strong>Tài khoản của tôi</strong>
              </span>
            </a>
          </div>


          <!-- Giỏ hàng -->
          <div class="item">
            <a href="index.php?controller=cart" class="yellow-text">
              <i class="fa fa-shopping-cart"></i>
              <span>Giỏ<br>hàng</span>
              <span class="cart-count"><?php echo $numberProduct; ?></span>
            </a>
          </div>

          <!-- Kiểm tra đơn -->
          <div class="item">
            <a href="index.php?controller=orders" class="yellow-text">
              <i class="fa fa-clipboard-list"></i>
              <span>Kiểm tra<br>đơn hàng</span>
            </a>
          </div>
        </div>



      </div>
    </div>
  </div>

  <!-- bottom header -->
  <div class="bottom-header">
    <div class="container-custom">
      <ul class="main-nav">
        <?php
        // load danh mục cha (cấp 1)
        $categories = $this->modelGetCategories();
        foreach ($categories as $rows): ?>
          <li class="has-submenu">
            <a href="index.php?controller=products&action=categories&category_id=<?php echo $rows->id; ?>">
              <?php echo $rows->name; ?>
              <?php
              // kiểm tra có danh mục con không
              $categoriesSub = $this->modelGetCategoriesSub($rows->id);
              if (!empty($categoriesSub)): ?>
                <i class="fa fa-caret-down" style="margin-left:5px;"></i>
              <?php endif; ?>
            </a>

                <?php if (!empty($categoriesSub)): ?>
              <div class="mega-menu">
                <div class="mega-menu-left">
                  <h4>Phân loại sản phẩm</h4>
                  <ul>
                    <?php foreach ($categoriesSub as $rowsSub): ?>
                      <li>
                        <a href="index.php?controller=products&action=categories&category_id=<?php echo $rowsSub->id; ?>">
                          <?php echo $rowsSub->name; ?>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              </div>
            <?php endif; ?>

          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <script>
    function checkLogin() {
      var isLoggedIn = <?php echo isset($_SESSION['customer_email']) ? 'true' : 'false'; ?>;
      if (!isLoggedIn) {
        window.location.href = "index.php?controller=account&action=login";
        return false;
      } else {
        window.location.href = "index.php?controller=wishlist";
      }
    }
  </script>


  </div>
  <!-- end bottom header -->
</header>
<header id="header" class="ab-header">
  <style>
    .my-search-box {
      position: relative;
      width: 100%;
      max-width: 530px;
      margin-bottom: 55px;

    }

    .my-search-input {
      width: 100%;
      height: 53px !important;
      padding: 0 60px 0 12px;
      /* chừa khoảng bên phải cho nút */
      border: 1px solid #000;
      border-radius: 6px;
      font-size: 14px;
      outline: none;
      box-sizing: border-box;
    }



    .my-search-box .my-search-input {
      width: 100%;
      height: 45px;
      /* padding: 0 60px 0 12px; */
      /* chừa khoảng bên phải cho nút */
      border: 1px solid #000;
      border-radius: 6px;
      font-size: 14px;
      outline: none;
      box-sizing: border-box;
    }

    .my-search-box .my-search-btn i {
      font-size: 10px;
      /* chỉnh icon nhỏ lại */
    }

    .my-search-box .my-search-btn {
      position: absolute;

      right: 4px;

      top: 50%;
      /* đặt giữa container theo trục dọc */
      transform: translateY(-50%);
      /* kéo icon lên đúng giữa */
      height: 45px;
      width: 60px;
      background: #000;
      border: 1px solid #000;

      /* bo góc phải cho đẹp */
      color: #fff !important;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }


    /* ----------------------------------------------------------- */
    html,
    body {
      margin: 0;
      padding: 0;
      width: 100%;
    }

    .mid-header {
      background-color: #080808;
      /* nền đen phủ full */
      width: 100%;
      min-height: 130px;

    }

    .mid-header-container {
      max-width: 1400px;
      /* giữ nội dung gọn trong khung */
      margin: 0 auto;
      /* căn giữa */
      padding: 0 20px;
      width: 100%;
    }

    .mid-header-row {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      /* dồn tất cả về bên trái */
      gap: 20px;
    }

    .header-search {
      flex: 1;
      /* để ô tìm kiếm chiếm hết không gian trống */
    }

    .mid-header .row {
      display: flex;
      align-items: center;
      /* căn giữa theo chiều dọc */
    }

    .logo {
      display: flex;
      justify-content: center;
      /* căn giữa ngang logo trong cột */
      align-items: center;
      /* căn giữa dọc logo trong cột */
      height: 140px;
      /* chiều cao bằng header */
    }

    .logo img {
      max-height: 100px;
      /* giữ giới hạn chiều cao */
      width: auto;
      margin: 0px 0px 0px 0px;
    }


    /*
  /* Input */
    .custom-search-box .custom-input {
      width: 100%;
      padding: 10px 50px 10px 14px;
      height: 53px;
      border: 1px solid #ddd;
      border-radius: 6px;
      background: #fff;
      font-size: 14px;
      outline: none;
      box-sizing: border-box;
    }

    .custom-search-box .custom-input::placeholder {
      color: #9a9a9a;
      font-style: italic;
    }

    /* Button */
    .custom-search-box {
      position: relative;
      /* bắt buộc để nút bám vào trong khung */
      display: inline-block;
      width: 100%;
      /* hoặc width theo thiết kế */
      max-width: 500px;
    }




    .custom-search-box .custom-btn {
      position: absolute;
      /* right: 115px; */

      transform: translateY(-50%);
      height: 44px;
      width: 70px;
      border-radius: 6px;
      background: #000;
      border: 1px solid #fff;
      color: #fff t;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 2;

    }

    /* ------------------ */
    .header-right-vertical {
      display: flex;
      align-items: center;
      gap: 25px;
      position: relative;
      left: -150px;
      top: -30px;

    }


    .header-right-vertical .item a {
      display: flex;
      align-items: center;
      font-size: 19px !important;
      text-decoration: none;
      color: rgba(255, 215, 0, 0.8);
      /* vàng #FFD700 nhưng nhạt bớt */
    }

    .header-right-vertical .item a:hover {
      color: #FFD700;
      /* khi hover thì vàng đậm hơn */
      opacity: 1;
    }


    .header-right-vertical .item i {
      margin-right: 6px;
      /* khoảng cách giữa icon và chữ */
      font-size: 18px;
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

    .header-account {
      color: #FFD700;
      /* Vàng */
      opacity: 0.6;
      /* Làm nhạt màu */
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
    }

    .yellow-text i {
      color: transparent;
      -webkit-text-stroke: 1px #FFD700;
      /* Màu vàng */
      opacity: 0.8;
      /* Nhạt giống chữ */
      font-size: 20px;
      /* Tăng kích thước cho rõ */
      font-weight: bold;
      /* Tạo cảm giác dày hơn */
      transition: opacity 0.2s;
    }

    .yellow-text:hover i {
      opacity: 1;
      /* Hover sáng lên */
    }


    /* Icon cũng nhạt theo */
    .yellow-text i {
      font-size: 18px;
    }


    .header-account:hover {
      opacity: 1;
      /* Khi hover sẽ rõ hơn */
    }

    .header-right-vertical .item a span {
      display: flex;
      flex-direction: column;
      /* chữ xếp dọc */
      line-height: 1.4;
      /* khoảng cách giữa các dòng */
      text-align: left;
      /* canh trái chữ */
    }

    .header-right-vertical .item a {
      display: flex;
      align-items: flex-start;
      /* icon nằm trên cùng với chữ */
      gap: 6px;
      text-decoration: none;
      color: rgba(255, 215, 0, 0.8);
    }

    .header-right-vertical .item a:hover {
      color: #FFD700;
    }

    .header-right-vertical .item i {
      font-size: 20px;
      margin-top: 3px;
      /* đẩy icon xuống một chút cho cân */
    }

    .header-right-vertical .item a span,
    .account-text,
    .account-text strong {
      font-size: 16px;
      /* hoặc 15-16px nếu muốn to hơn */
      line-height: 1.3;
      font-weight: normal;
    }

    .suggest-box {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 8px;
      max-height: 400px;
      overflow-y: auto;
      z-index: 9999;
      display: none;
    }

    .suggest-item {
      display: flex;
      align-items: center;
      padding: 8px 10px;
      border-bottom: 1px solid #eee;
      transition: background 0.2s;
      text-decoration: none;
    }

    .suggest-item:last-child {
      border-bottom: none;
    }

    .suggest-item:hover {
      background: #f7f7f7;
    }

    .suggest-item img {
      width: 45px;
      height: 45px;
      object-fit: cover;
      border-radius: 6px;
      margin-right: 10px;
    }

    .suggest-item .info {
      display: flex;
      flex-direction: column;
    }

    .suggest-item .name {
      font-size: 14px;
      font-weight: 500;
      color: #333;
    }

    .suggest-item .price {
      font-size: 13px;
      color: #d32f2f;
    }

    .suggest-empty {
      padding: 10px;
      text-align: center;
      color: #777;
      font-size: 13px;
    }

    a {
      text-decoration: none;
      color: inherit;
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
            <form action="index.php" method="get" class="my-search-box" autocomplete="off">
              <input type="hidden" name="controller" value="search">
              <input type="text" name="key" placeholder="Tìm sản phẩm bạn mong muốn..." class="my-search-input" id="searchInput">
              <button type="submit" class="my-search-btn">
                <i class="fa fa-search"></i>
              </button>

              <!-- ✅ Hộp hiển thị gợi ý -->
              <div id="suggestBox" class="suggest-box"></div>
            </form>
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
            <style>
              .account-link {
                display: flex;
                position: relative;

                gap: 10px;
                align-items: center;
              }

              /* menu xổ xuống */
              .account-dropdown {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                background-color: #111;
                border: 1px solid #333;
                border-radius: 4px;
                min-width: 160px;
                z-index: 999;
              }

              .account-link:hover .account-dropdown {
                display: block;
              }

              .account-dropdown a {
                display: block;
                padding: 8px 12px;
                color: #FFD700;
                text-decoration: none;
                font-size: 14px;
              }

              .account-dropdown a:hover {
                background-color: #222;
                color: #fff;
              }
            </style>

            <div class="item">
              <?php if (isset($_SESSION['customer_name'])): ?>
                <div class="yellow-text account-link" style="color:#FFD700;">
                  <i class="fa fa-user"></i>
                  <span class="account-text">
                    Tài khoản của<br>
                    <strong><?php echo htmlspecialchars($_SESSION['customer_name']); ?></strong>
                    <i class="fa fa-caret-down" style="margin-left: 5px;"></i>
                  </span>

                  <!-- ✅ Thêm menu xổ xuống -->
                  <div class="account-dropdown">
                    <a href="index.php?controller=account&action=profile">
                      <i class="fa fa-user-circle"></i> Tài khoản của tôi
                    </a>
                    <a href="index.php?controller=account&action=logout">
                      <i class="fa fa-sign-out"></i> Đăng xuất
                    </a>
                  </div>
                </div>
              <?php else: ?>
                <a href="index.php?controller=account&action=login" class="yellow-text account-link" style="display:flex; align-items:center; gap:5px;">
                  <i class="fa fa-user"></i>
                  <span class="account-text">
                    Đăng nhập / Đăng ký<br>
                    <strong>Tài khoản của tôi</strong>
                  </span>
                </a>
              <?php endif; ?>
            </div>


            <style>
              .item {
                position: relative;
              }

              .item a {
                display: flex;
                align-items: center;
                gap: 5px;
                color: #FFD700;
                text-decoration: none;
                position: relative;
              }

              .item a i {
                font-size: 20px;
                position: relative;
              }

              /* Huy hiệu đỏ hiển thị số lượng sản phẩm */
              .cart-count {
                position: absolute;
                top: -11px;
                left: 10px;
                background-color: red;
                color: white;
                font-weight: bold;
                border-radius: 50%;
                width: 10px;
                height: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
              }

              /* 👇 Chỉ thu nhỏ phần chữ số bên trong */
              .cart-count .cart-number {
                transform: scale(0.7);
                /* 👈 chỉ nhỏ chữ, không ảnh hưởng khung */
                display: inline-block;
              }


              .item a:hover {
                color: #fff;
                font-size: 5px;
              }
            </style>

            <!-- Giỏ hàng -->
            <div class="item">
              <a href="index.php?controller=cart" class="yellow-text">
                <i class="fa fa-shopping-cart"></i>
                <span>Giỏ<br>hàng</span>

                <!-- Huy hiệu số lượng -->
                <span class="cart-count">
                  <span class="cart-number"><?php echo $numberProduct ?? 0; ?></span>
                </span>

              </a>
            </div>


            <!-- Kiểm tra đơn -->
            <div class="item">
              <a href="index.php?controller=orderhistory" class="yellow-text">
                <i class="fa fa-clipboard-list"></i>
                <span>Kiểm tra<br>đơn hàng</span>
              </a>


            </div>
          </div>



        </div>
        <style>
          .hd-header-benefit-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-top: -50px;

            margin-right: 260px;
          }

          .hd-benefit-item i {
            color: transparent;
            /* xóa màu bên trong icon */
            -webkit-text-stroke: 1px #FFD700;
            /* viền vàng */
            background-color: #000;
            /* nền đen (nếu nền header đen thì hoà vào luôn) */
            font-size: 18px;
            font-weight: bold;
            margin-right: 5px;
            vertical-align: middle;
            transition: all 0.2s ease;
            position: relative;

          }

          .hd-benefit-item {
            color: #FFD700;
            /* chữ vàng */
            display: flex;
            align-items: center;
            gap: 6px;
          }

          .hd-benefit-item:hover i {
            -webkit-text-stroke: 2px #FFD700;
            /* hover nét vàng đậm hơn */
          }
        </style>
        <div class="hd-header-benefit-row">
          <div class="hd-benefit-item">
            <i class="fa fa-award"></i>
            Đảm bảo chất lượng
          </div>
          <div class="hd-benefit-item">
            <i class="fa fa-truck"></i>
            Miễn phí vận chuyển
          </div>
          <div class="hd-benefit-item">
            <i class="fa fa-check-circle"></i>
            Mở hộp kiểm tra nhận hàng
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
                <?php echo strtoupper($rows->name); ?>
                <?php
                // kiểm tra có danh mục con không
                $categoriesSub = $this->modelGetCategoriesSub($rows->id);
                if (!empty($categoriesSub)): ?>
                  <i class="fa fa-caret-down" style="margin-left:5px;"></i>
                <?php endif; ?>
              </a>

              <?php if (!empty($categoriesSub)): ?>
                <ul class="submenu">
                  <?php foreach ($categoriesSub as $rowsSub): ?>
                    <li>
                      <a href="index.php?controller=products&action=categories&category_id=<?php echo $rowsSub->id; ?>">
                        <?php echo $rowsSub->name; ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const accountText = document.querySelector(".account-text");
        if (accountText) {
          accountText.style.cursor = "pointer";
          accountText.addEventListener("click", function() {
            window.location.href = "index.php?controller=account&action=profile";
          });
        }
      });
    </script>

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
      const input = document.getElementById("searchInput");
      const box = document.getElementById("suggestBox");

      input.addEventListener("input", function() {
        const key = this.value.trim();

        if (key.length === 0) {
          box.style.display = "none";
          box.innerHTML = "";
          return;
        }

        fetch("index.php?controller=search&action=ajaxSearch&key=" + encodeURIComponent(key))
          .then(response => response.text())
          .then(html => {
            box.innerHTML = html;
            box.style.display = html.trim() ? "block" : "none";
          });
      });

      // Ẩn khi click ra ngoài
      document.addEventListener("click", function(e) {
        if (!box.contains(e.target) && e.target !== input) {
          box.style.display = "none";
        }
      });
    </script>


    <style>
      .bottom-header {
        background: #F8E21C;
        border-top: 2px solid #000;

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

      /* Mặc định cho tất cả link */
      .main-nav a {
        display: block;
        padding: 14px 18px;
        text-decoration: none;
        color: #000;
        font-weight: bold;
        font-size: 14px;
        text-transform: uppercase;
        transition: all 0.25s ease;
      }

      /* -------- MENU CẤP 1 -------- */
      .main-nav>li>a {
        background: #F8E21C;
        /* nền vàng */
        color: #000;
        /* chữ đen */
      }

      /* Hover chỉ áp dụng cho menu cha */
      .main-nav>li:hover>a {
        background: #000;
        /* nền đen */
        color: #F8E21C;
        /* chữ vàng */
      }

      /* -------- MENU CẤP 2 (submenu) -------- */
      .submenu a {
        background: #fff;
        /* nền trắng */
        color: #000;
        /* chữ đen */
        text-transform: none;
        /* không cần in hoa nếu muốn nhẹ hơn */
        font-weight: normal;
      }

      /* Menu con hover không đổi màu */
      .submenu a:hover {
        background: #fff;
        color: #000;
        text-decoration: none;
      }


      /* submenu */
      .submenu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 220px;
        background: #fff;
        list-style: none;
        padding: 0;
        margin: 0;
        border: 1px solid #ccc;
        z-index: 999;
      }

      .submenu li a {
        padding: 10px 15px;
        font-weight: normal;
        color: #000;
        text-transform: none;
      }

      .submenu li a:hover {
        background: #f0f0f0;
        color: #000;
      }

      .has-submenu:hover .submenu {
        display: block;
      }
    </style>











    </div>
    <!-- end bottom header -->
  </header>
    <!doctype html>
    <html lang="vi">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="content-language" content="vi" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <meta name="robots" content="noodp,index,follow" />
        <meta name="revisit-after" content="1 days" />
        <title>Media Mart</title>
        <link rel="canonical" href="index.html">
        <style>
            body {
                margin: 0;
                font-family: Arial, sans-serif;
            }

            .main {
                min-height: 60vh;
                /* 70% chiều cao viewport */
            }

            .container {
                max-width: 1400px;
                margin: 0 auto;
                padding: 0 20px;
            }

            /* Flex row */
            .row {
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
            }

            /* Grid cột chia 4 */
            .grid-4 {
                flex: 1 1 calc(25% - 20px);
            }

            .grid-3 {
                flex: 1 1 calc(33.333% - 20px);
            }

            .grid-2 {
                flex: 1 1 calc(50% - 20px);
            }

            .grid-1 {
                flex: 1 1 100%;
            }

            /* Slide cơ bản */
            .carousel {
                position: relative;
                overflow: hidden;
            }

            .carousel-inner {
                display: flex;
                transition: transform 0.5s ease;
            }

            .carousel-item {
                min-width: 100%;
            }

            .carousel-item img {
                width: 100%;
                display: block;
            }

            /* Footer */
        </style>
    </head>

    <body class="index">
        <!-- header -->
        <?php
        include "controllers/HeaderController.php";
        $obj = new HeaderController();
        $obj->index();
        ?>
        <?php
        // lấy controller & action
        $controller = $_GET['controller'] ?? 'home';
        $action     = $_GET['action'] ?? 'index';

        // map tên đẹp cho controller
        $controllerNames = [
            "home"    => "Trang chủ",
            "cart"    => "Giỏ hàng",
            "product" => "Sản phẩm",
            "news"    => "Tin tức"
        ];

        // map tên đẹp cho action
        $actionNames = [
            "login"    => "Đăng nhập",
            "register" => "Đăng ký",
            "forgot"   => "Quên mật khẩu",
            "profile"  => "Thông tin cá nhân",
            "index"    => "" // để trống nếu chỉ hiển thị controller
        ];
        ?>

        <!-- Breadcrumb -->
        <div class="breadcrumb-wrapper" style="background:#f8f8f8; padding:20px; font-size:13px; color:#000; margin-bottom:40px;">
            <div class="container">
                <a href="index.php" style="color:#000; text-decoration:none;">Trang chủ</a>

                <?php if ($controller != "home"): ?>
                    <span style="margin:0 6px; color:#999;">/</span>
                    <a href="index.php?controller=<?= $controller ?>" style="color:#000; text-decoration:none;">
                        <?= $controllerNames[$controller] ?? ucfirst($controller) ?>
                    </a>
                <?php endif; ?>

                <?php if (!empty($actionNames[$action])): ?>
                    <span style="margin:0 6px; color:#999;">/</span>
                    <span style="color:#000;"><?= $actionNames[$action] ?></span>
                <?php endif; ?>
            </div>
        </div>


        <!-- End Breadcrumb -->

        <!-- End Breadcrumb -->

        <!-- end header -->

        <!-- Content -->
        <div class="container">
            <div class="main">
                <?php if (isset($this) && property_exists($this, 'view')) {
                    echo $this->view;
                } ?>
            </div>
        </div>
        <!-- End Content -->

        <!-- Services -->

        <!-- Services -->









        <!-- Footer -->
        <style>
            footer {
                background: #fff;
                padding: 40px 0;
                border-top: 1px solid #ddd;
                font-family: Arial, sans-serif;
            }

            .footer-row {
                display: flex;
                flex-wrap: wrap;
                gap: 60px;
            }

            .footer-col {
                flex: 0 0 20%;
                max-width: 25%;
            }


            .footer-col h3 {
                font-size: 17px;
                margin-bottom: 15px;
                font-weight: bold;
            }

            .footer-col ul {
                list-style: disc;
                list-style-position: inside;
                /* dấu chấm nằm trong nội dung */
                padding-left: 0;
            }

            .footer-col:first-child ul {
                list-style: none;
            }

            .footer-col ul li {

                margin-bottom: 10px;
                font-size: 14px;
                color: #666;
                /* chữ xám nhạt hơn */
            }

            .footer-col ul li a {

                color: #333;
                text-decoration: none;
            }

            .footer-col ul li i {
                margin-right: 8px;
                /* khoảng cách icon và chữ */

            }

            .footer-col ul li a:hover {
                text-decoration: underline;
            }

            .footer-subscribe {

                background: #f8f8f8;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 40px;
                padding: 25px 150px;
                flex-wrap: wrap;
            }

            .subscribe-left h3,
            .subscribe-right h3 {
                font-size: 18px;
                font-weight: 600;
                margin-bottom: 10px;
                color: #000;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .subscribe-left form {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
            }

            .subscribe-left input {
                padding: 10px 16px;
                border-radius: 30px;
                border: 1px solid #ddd;
                outline: none;
                min-width: 240px;
                font-size: 14px;
            }

            .subscribe-left button {
                background: #000;
                color: #fff;
                border: none;
                padding: 10px 22px;
                border-radius: 30px;
                cursor: pointer;
                font-weight: 600;
                transition: background 0.3s;
            }

            .page-content .subscribe-left button:hover {
                background: #222;
            }

            .social-icons {
                display: flex;
                gap: 12px;
            }

            .social-icons a {
                width: 38px;
                height: 38px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                border: 1px solid #000;
                color: #000;
                text-decoration: none !important;
                /* ✅ không gạch chân icon */
                transition: all 0.3s;
            }

            .page-content .social-icons a:hover {
                background: #000;
                color: #fff;
            }

            @media (max-width: 768px) {
                .footer-subscribe {
                    flex-direction: column;
                    text-align: center;
                    padding: 25px 20px;
                }

                .subscribe-left form {
                    justify-content: center;
                }
        </style>


        <footer>
            <div class="footer-subscribe">
                <div class="subscribe-left">
                    <form>
                        <h3><i class="fa-solid fa-envelope-open-text"></i> Đăng ký nhận tin</h3>
                        <input type="email" placeholder="Nhập email của bạn..." required>
                        <button type="submit">Đăng ký</button>
                    </form>
                </div>
                <div class="subscribe-right">
                    <h3>Kết nối với chúng tôi</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="container">


                <div class="footer-row">
                    <!-- Cột 1 -->
                    <div class="footer-col">
                        <h3>Văn phòng chính</h3>
                        <ul>
                            <li><i class="fas fa-map-marker-alt"></i> 198A Mã Lò, P. Bình Trị Đông A, Q. Bình Tân, TP. Hồ Chí Minh</li>
                            <li><i class="fas fa-phone-alt"></i> 1900 88 68 99</li>
                            <li><i class="fas fa-envelope"></i> hotro@abbeautyworld.com</li>
                        </ul>


                    </div>

                    <!-- Cột 2 -->
                    <div class="footer-col">
                        <h3>Về AB Beauty World</h3>
                        <ul>
                            <li><a href="#">Giới thiệu</a></li>
                            <li><a href="#">Tuyển dụng</a></li>
                            <li><a href="index.php?controller=contact">Liên hệ</a></li>
                            <li><a href="index.php?controller=news">Tin tức / Blog</a></li>
                            <li><a href="#">Hệ thống cửa hàng</a></li>
                        </ul>
                    </div>

                    <!-- Cột 3 -->
                    <div class="footer-col">
                        <h3>Hỗ trợ khách hàng</h3>
                        <ul>
                            <li><a href="#">Các câu hỏi thường gặp</a></li>
                            <li><a href="#">Hướng dẫn đặt hàng</a></li>
                            <li><a href="#">Phương thức vận chuyển</a></li>
                            <li><a href="#">Phương thức thanh toán</a></li>
                        </ul>
                    </div>

                    <!-- Cột 4 -->
                    <div class="footer-col">
                        <h3>Chính sách và Điều khoản</h3>
                        <ul>
                            <li><a href="#">Chính sách đổi hàng</a></li>
                            <li><a href="#">Chính sách bảo mật thanh toán</a></li>
                            <li><a href="#">Chính sách bảo mật thông tin cá nhân</a></li>
                            <li><a href="#">Chính sách giải quyết khiếu nại</a></li>
                            <li><a href="#">Điều khoản sử dụng</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>



        <!-- Gắn chatview -->
        <?php include __DIR__ . "/ChatView.php"; ?>


    </body>


    </html>
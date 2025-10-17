<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="content-language" content="vi" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="robots" content="noodp,index,follow" />
    <meta name="revisit-after" content="1 days" />
    <title>AB Beautyworld</title>
    <link rel="canonical" href="index.html">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;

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
        footer {
            background: #f5f5f5;
            padding: 40px 20px;
        }

        .footer-row {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .footer-col {
            flex: 1 1 25%;
        }

        .bottom-footer {
            text-align: center;
            padding: 15px;
            background: #ddd;
            margin-top: 20px;
        }

        html {
            overflow-y: scroll;
            /* luôn chừa chỗ cho scrollbar dọc */
        }
    </style>
</head>

<body class="index">
    <!-- header -->
    <?php
    include "controllers/HeaderController.php";
    $obj = new HeaderController();
    $obj->index();
    ?>
    <!-- end header -->
    <!-- Content -->
    <div class="container">
        <!-- slide -->
        <div class="carousel">
            <div class="carousel-inner">
                <div class="carousel-item"><img src="assets/frontend/images/banner2.png" alt="Ảnh 1"></div>
                <div class="carousel-item"><img src="assets/frontend/images/banner3.png" alt="Ảnh 2"></div>
                <div class="carousel-item"><img src="assets/frontend/images/banner4.png" alt="Ảnh 3"></div>
            </div>
        </div>
        <!-- end slide -->

        <!-- main -->
        <div class="main">
            <?php if (isset($this) && property_exists($this, 'view')) {
                echo $this->view;
            } ?>
        </div>
        <!-- end main -->
    </div>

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
    </style>


    <footer>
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
                        <li><a href="#">Liên hệ</a></li>
                        <li><a href="#">Tin tức / Blog</a></li>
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


</body>

</html>
<?php
$this->layoutPath = "LayoutTTrong.php";

// Nếu vừa apply thì cho phép hiển thị 1 lần
if (isset($_SESSION['coupon_once'])) {
    unset($_SESSION['coupon_once']); // Giữ coupon lần này, sau đó xóa flag
} else {
    // Reload hoặc vào lại checkout sau → xóa coupon
    unset($_SESSION['coupon']);
}
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    .checkout-container {
        display: grid;
        grid-template-columns: 53% 42%;
        gap: 20px;
        margin-top: 20px;
        align-items: start;

    }

    .checkout-wrapper {
        background: linear-gradient(to right, #f3f4f6, #f9fafb);
        /* xám rất nhạt */
        /* xám nhạt gradient */

        /* viền đen */
        border-radius: 10px;
        padding: 20px;


        /* căn giữa */

    }

    .order-summary h3 {
        font-size: 22px;
        /* chữ to hơn */
        font-weight: 700;
        /* đậm hơn */
        text-align: center;

    }

    .checkout-box {
        background: #fff;
        border: 2px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        /* thêm padding để box có khoảng cách đẹp */
    }

    .checkout-box h3 {
        font-size: 18px;
        margin: 10px -20px 10px -20px;
        /* tràn ra đúng bằng padding */
        padding: 10px 20px;
        /* padding trong để chữ không dính viền */
        border-bottom: 2px solid #ddd;
        border-top-left-radius: 8px;
        /* bo viền góc trên theo box */
        border-top-right-radius: 8px;
        background: #fafafa;
        /* optional: nền nhạt cho header */
    }




    .checkout-box label {
        font-weight: 500;
        display: block;
        margin-bottom: 5px;
    }

    .checkout-box input[type="text"],
    .checkout-box input[type="email"],
    .checkout-box input[type="tel"] {
        width: 90%;
        /* thay vì 100% */
        padding: 10px;
        border: 1.5px solid #ccc;
        border-radius: 6px;
        margin-bottom: 15px;

        /* trung bình */
        font-size: 18px;



    }

    .order-summary .product-name {
        font-size: 16px;
        font-weight: 500;
        /* vừa phải thôi */
        color: #111;
        text-shadow: 0 0 0.8px #000;
        /* tạo viền mảnh để chữ nhìn đậm hơn */
    }

    .checkout-box input[type="text"],
    .checkout-box input[type="email"],
    .checkout-box input[type="tel"] {
        font-weight: 500;
        /* Đậm hơn */
        color: #111;
        text-shadow: 0 0 0.7px #000;
        /* Đậm màu hơn */
    }

    .checkout-box .payment-methods {
        display: flex;
        flex-direction: column;
        /* radio xuống hàng */
        justify-content: center;
        /* căn giữa dọc */
        height: 100%;
        /* chiếm hết chiều cao box */
    }

    .checkout-box .payment-methods label {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        font-weight: normal;
        cursor: pointer;
    }

    .checkout-box .payment-methods input {
        margin-right: 10px;
    }

    .order-summary .product {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .order-summary .total {
        border-top: 1px solid #ddd;
        margin-top: 15px;
        padding-top: 10px;
        font-weight: bold;
        color: #111 !important;/
    }

    .discount-code {
        margin-top: 15px;
        display: flex;
        gap: 10px;
    }

    .discount-code input {
        flex: 1;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .discount-code button {
        background: #f6f6f6;
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 8px 15px;
        cursor: pointer;
    }

    .checkout-actions {
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
    }

    .checkout-actions button {
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }



    .btn-submit {
        background: #0f9d58;
        color: #fff;
    }

    .checkout-title {
        text-align: center;
        margin-top: -10px;
        font-size: 20px;
        font-weight: 500;
        color: #666;
        /* chữ nhạt hơn */
    }

    /* Tiêu đề "Thông tin vận chuyển" */
    .shipping-box h3 {
        position: relative;
        font-size: 22px;
        color: #0f9d58;
        /* xanh đậm */
        font-weight: 600;
        top: -25px;
    }

    /* Tiêu đề "Đơn hàng của bạn" */
    .order-summary h3 {
        position: relative;
        font-size: 22px;
        color: #e50000;
        /* cam */
        font-weight: 600;
        text-align: center;
        top: -25px;
    }

    .payment-box {
        margin-top: 20px;
        /* đẩy cách xa hơn box trên */

        /* thêm khoảng cách bên trong */
    }

    .checkout-action {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100%;
        margin-top: 35px;
        padding: 0 5px;
        gap: 20px;
    }


    /* nút Về giỏ hàng */
    .btn-back {
        background: #fff;
        color: #333;
        font-weight: 600;
        padding: 12px 20px;
        border: 1.5px solid #ccc;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .btn-back:hover {
        background: #f8f8f8;
        border-color: #999;
        transform: translateY(-1px);
    }

    /* nút Thanh toán */
    .btn-submit {
        background: #d32f2f;
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        padding: 14px 35px !important;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(211, 47, 47, 0.25);
        margin-right: 10px;
    }


    .btn-submit:hover {
        background: #b71c1c;
        transform: translateY(-2px);
    }
</style>
<style>
    .discount-code-box {
        background: #fff;
        border-radius: 8px;
        border: 1px solid #eee;
        padding: 14px 16px;
        margin-top: 18px;
    }

    .discount-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-weight: 500;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .discount-icon {
        color: #ffc107;
        margin-right: 7px;
        font-size: 18px;
    }

    .discount-link {
        color: #2196f3;
        font-size: 15px;
        text-decoration: none;
        cursor: pointer;
        margin-left: auto;
    }

    .discount-link:hover {
        text-decoration: underline;
    }

    .discount-input-row {
        display: flex;
        gap: 10px;
        margin-bottom: 6px;
    }

    .discount-input-row input[type="text"] {
        flex: 1;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
    }

    .discount-input-row button {
        background: #f18787ff;
        /* đỏ lợt khi chưa nhập */
        color: #fff;
        font-weight: 600;
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.1s ease;
    }

    .discount-input-row button.active {
        background: #e53935;
        /* đỏ đậm khi đã nhập */
    }

    .discount-input-row button:hover {
        transform: translateY(-1px);
    }

    .discount-note {
        font-size: 13px;
        color: #888;
        margin-top: 2px;
    }
</style>
<style>
    .checkout-box.payment-box {
        padding: 0 20px 20px;
        /* bỏ padding-top vì h3 đã có nền */
    }

    .payment-box h3 {
        color: #0f9d58;
        /* xanh giống thông tin vận chuyển */
        font-size: 21px;
        font-weight: 600;
    }

    .payment-methods {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .payment-methods label {
        display: flex;
        align-items: center;
        font-size: 16px;
        gap: 8px;
        cursor: pointer;
    }

    .payment-methods label {
        display: flex;
        align-items: center;
        font-size: 16px;
        gap: 8px;
        cursor: pointer;
    }

    /* --- MoMo logo --- */
    .momo-logo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        font-family: Arial, sans-serif;
        color: #fff;
        background: linear-gradient(135deg, #A50064, #D82D8B);
    }

    /* --- QR logo --- */
    .qr-logo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        font-family: Arial, sans-serif;
        color: #fff;
        background: #000;
        /* nền đen trắng QR */
    }


    .payment-methods i {
        font-size: 20px;
        color: #0f9d58;
        width: 22px;
        text-align: center;
    }
</style>

<div class="checkout-wrapper">
    <h2 class="checkout-title">
        Vui lòng kiểm tra thông tin và hoàn tất đơn hàng của bạn
    </h2>

    <form method="post" action="index.php?controller=order&action=checkout">
        <div class="checkout-container">
            <!-- Cột trái: Thông tin vận chuyển + Thanh toán -->
            <div>
                <div class="checkout-box shipping-box">
                    <h3>Thông tin vận chuyển</h3>

                    <label>Họ và tên *</label>
                    <input type="text" name="fullname" readonly
                        value="<?php echo isset($customer->name) ? $customer->name : ''; ?>">

                    <label>Email *</label>
                    <input type="email" name="email" readonly
                        value="<?php echo isset($customer->email) ? $customer->email : ''; ?>">

                    <label>Điện thoại *</label>
                    <input type="tel" name="phone" readonly
                        value="<?php echo isset($customer->phone) ? $customer->phone : ''; ?>">

                    <label>Địa chỉ giao hàng *</label>
                    <input type="text" name="address" readonly
                        value="<?php echo isset($customer->address) ? $customer->address : ''; ?>">
                    <div style="display:flex; justify-content:flex-end; margin-top:10px;">
                        <button type="button" id="editBtn"
                            style="background:#0f9d58; color:#fff; padding:8px 15px; border:none; border-radius:6px; cursor:pointer;">
                            Chỉnh sửa
                        </button>
                    </div>

                </div>


                <div class="checkout-box payment-box">
                    <h3>Phương thức thanh toán</h3>
                    <div class="payment-methods">
                        <label>
                            <input type="radio" name="payment_method" value="COD" checked>
                            <i class="fa-solid fa-truck"></i> Thanh toán khi nhận hàng (COD)
                        </label>

                        <label>
                            <input type="radio" name="payment_method" value="QR">
                            <span class="qr-logo">QR</span>
                            Thanh toán bằng QR
                        </label>

                        <label>
                            <input type="radio" name="payment_method" value="Momo">
                            <span class="momo-logo">MoMo</span>
                            Ví điện tử MoMo
                        </label>

                        <label>
                            <input type="radio" name="payment_method" value="Visa">
                            <i class="fa-brands fa-cc-visa"></i> Thẻ Visa/MasterCard
                        </label>

                    </div>
                    <!--  -->

                </div>
                <style>
                    .checkout-actions .btn-submit {

                        /* đỏ tươi */
                        color: #fff;
                        font-size: 18px;
                        /* chữ lớn hơn */
                        font-weight: 600;
                        /* đậm hơn */
                        padding: 15px 18px;
                        /* khung to hơn */
                        border-radius: 8px;
                        /* bo góc đẹp hơn */
                        transition: background 0.3s ease;
                    }
                </style>
                <!-- Nút hành động dưới cùng -->

            </div>

            <!-- Cột phải: Đơn hàng -->
            <style>
                /* Thêm vào cuối <style> */
                .order-summary .product {
                    display: flex;
                    align-items: center;
                    margin-bottom: 0;
                    padding: 14px 0;
                    border-bottom: 1px solid #e0e0e0;

                    /* 💥 tạo khoảng cách giữa tên và giá */
                }

                .order-summary .product-name {
                    flex: 1;
                    margin-right: 10px;
                    /* 💥 đẩy giá tiền cách xa hơn */
                    line-height: 1.4;
                }

                .order-summary .product:last-child {
                    border-bottom: none;
                }

                /* Thêm vào cuối <style> */

                .order-summary .product-price {
                    color: #e50000;
                    font-weight: 700;
                    font-size: 15px;
                }
            </style>
            <div>

                <div class="checkout-box order-summary">
                    <h3>Đơn hàng của bạn</h3>
                    <?php if (isset($cart) && count($cart) > 0): ?>
                        <?php foreach ($cart as $product): ?>
                            <div class="product">
                                <img src="assets/upload/products/<?php echo $product['photo']; ?>"
                                    style="width:50px; height:50px; object-fit:cover; border-radius:6px; margin-right:10px;">
                                <div style="flex:1;">
                                    <div class="product-name"><?php echo $product['name']; ?></div>
                                </div>
                                <div style="display:flex; flex-direction:column; align-items:flex-end;">
                                    <div class="product-price">
                                        <?php echo number_format($product['price'], 0, ",", "."); ?>đ
                                    </div>
                                    <div style="color:#666; font-size:14px;">x<?php echo $product['number']; ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Khung cho tạm tính, thuế, phí vận chuyển -->
                    <div style="background:#f6f6f6; border-radius:8px; border:1px solid #eee; padding:16px 18px; margin-bottom:10px;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                            <span>Tạm tính:</span>
                            <span><?php echo number_format($total, 0, ",", "."); ?>đ</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                            <span>Thuế (VAT):</span>
                            <span>0đ</span>
                        </div>
                        <div style="display:flex; justify-content:space-between;">
                            <span>Phí vận chuyển:</span>
                            <span>0đ</span>
                        </div>
                        <hr style="border:0; border-top:1.5px solid #e0e0e0; margin:14px 0 8px 0;">

                        <?php if (isset($_SESSION['coupon'])):
                            $coupon = $_SESSION['coupon'];
                            $discount = round($total * ($coupon['percent'] / 100));
                            $newTotal = $total - $discount;
                        ?>
                            <style>
                                .discount-applied-box {
                                    background: #fff5f5;
                                    border: 1.5px solid #f8caca;
                                    border-radius: 10px;
                                    padding: 12px 14px;
                                    margin-bottom: 12px;
                                    box-shadow: 0 2px 5px rgba(255, 0, 0, 0.05);
                                    font-family: 'Inter', sans-serif;
                                    transition: all 0.3s ease;
                                }

                                .discount-applied-box:hover {
                                    transform: translateY(-1px);
                                    box-shadow: 0 3px 8px rgba(255, 0, 0, 0.12);
                                }

                                .discount-applied-header {
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                }

                                .discount-left {
                                    display: flex;
                                    align-items: center;
                                    gap: 6px;
                                }

                                .discount-applied-header i {
                                    color: #e74c3c;
                                    font-size: 18px;
                                }

                                .discount-applied-header .code {
                                    font-weight: 600;
                                    color: #b71c1c;
                                    background: #ffe4e4;
                                    padding: 3px 8px;
                                    border-radius: 6px;
                                    font-size: 14px;
                                }

                                .discount-applied-header .percent {
                                    background: #e53935;
                                    color: #fff;
                                    font-size: 13px;
                                    padding: 2px 6px;
                                    border-radius: 6px;
                                }

                                .discount-applied-header .remove {
                                    color: #d63031;
                                    font-size: 18px;
                                    font-weight: bold;
                                    text-decoration: none;
                                    transition: color 0.2s;
                                }

                                .discount-applied-header .remove:hover {
                                    color: #b71c1c;
                                }

                                .discount-applied-footer {
                                    margin-top: 8px;
                                    font-size: 14px;
                                    color: #555;
                                }

                                .discount-applied-footer .amount {
                                    color: #d32f2f;
                                    font-weight: 600;
                                    margin-left: 4px;
                                }
                            </style>
                            <!-- Khung hiển thị mã giảm giá đẹp hơn -->
                            <div class="discount-applied-box">
                                <div class="discount-applied-header">
                                    <div class="discount-left">
                                        <i class="fa-solid fa-tag"></i>
                                        <span class="code"><?= htmlspecialchars($coupon['code']) ?></span>
                                        <span class="percent">-<?= $coupon['percent'] ?>%</span>
                                    </div>
                                    <a href="index.php?controller=order&action=removeCoupon" class="remove">&times;</a>
                                </div>
                                <div class="discount-applied-footer">
                                    Tiết kiệm được <strong><?= number_format($discount, 0, ",", ".") ?>đ</strong>
                                </div>
                            </div>


                            <!-- Giảm giá nằm ngoài khung đỏ -->
                            <!-- Giảm giá nằm ngoài khung đỏ -->
                            <div style="
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
  color: #e50000;
  font-size: 17px;
  font-weight: 500;
">
                                <span>Giảm giá (<?= htmlspecialchars($coupon['code']) ?>):</span>
                                <span style="font-weight: 600;">-<?= number_format($discount, 0, ',', '.') ?>đ</span>
                            </div>

                            <!-- Tổng cộng sau giảm -->
                            <div class="total" style="
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: 550;
  margin-top: 12px;
">
                                <span style="font-size: 19px; color: #333;">Tổng cộng:</span>
                                <span style="color: #e50000; font-size: 24px; font-weight: 550;">
                                    <?= number_format($newTotal, 0, ",", "."); ?>đ
                                </span>
                            </div>
                        <?php else: ?>
                            <!-- Tổng cộng bình thường -->
                            <div class="total" style="
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: 550;
  margin-top: 12px;
">
                                <span style="font-size: 19px; color: #333;">Tổng cộng:</span>
                                <span style="color: #e50000; font-size: 22px; font-weight: 550;">
                                    <?= number_format($total, 0, ",", "."); ?>đ
                                </span>
                            </div>
                        <?php endif; ?>



                    </div>

                    <!-- MÃ GIẢM GIÁ -->
                    <div class="discount-code-box">
                        <?php if (isset($_SESSION["coupon"])):
                            $coupon = $_SESSION["coupon"];
                        ?>
                            <!-- Khi mã đã áp dụng -->

                        <?php else: ?>
                            <!-- Khi chưa nhập mã -->
                            <style>
                                .discount-title {
                                    display: flex;
                                    align-items: center;
                                    justify-content: space-between;
                                    font-weight: 500;
                                    font-size: 16px;
                                    color: #111;
                                    margin-bottom: 6px;
                                    padding: 2px 0px;
                                }

                                .discount-icon {
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: #ffc107;
                                    margin-right: 0px;
                                    font-size: 18px;
                                }

                                .discount-title span {
                                    display: flex;
                                    align-items: center;
                                    gap: 6px;
                                }

                                .discount-link {
                                    color: #2196f3;
                                    font-size: 15px;
                                    font-weight: 500;
                                    text-decoration: none;
                                    transition: color 0.2s ease;
                                }

                                .discount-link:hover {
                                    text-decoration: underline;
                                    color: #0b7dda;
                                }
                            </style>
                            <div class="discount-title">
                                <span>
                                    <i class="fa-solid fa-tag discount-icon"></i>
                                    Bạn có mã giảm giá?
                                </span>
                                <a href="#" class="discount-link" onclick="showAvailableCoupons(event)">Xem mã có sẵn</a>
                            </div>

                            <div class="discount-input-row">
                                <input type="text" id="coupon_code" placeholder="Nhập mã giảm giá...">
                                <button type="button" id="applyCouponBtn">Áp dụng</button>
                            </div>


                            <div class="discount-note">
                                Nhập mã giảm giá để được ưu đãi tốt nhất
                            </div>
                            <?php if (isset($_SESSION['coupon_message'])): ?>
                                <div style="margin-top:8px;color:red;font-weight:500;">
                                    <?= $_SESSION['coupon_message'];
                                    unset($_SESSION['coupon_message']); ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <script>
                        function showAvailableCoupons(e) {
                            e.preventDefault();
                            alert("Mã hiện có:\n123 - Giảm 12%");
                        }
                    </script>


                </div>
                <style>
                    .checkout-action {
                        display: flex;
                        justify-content: end;
                        /* Căn giữa thay vì flex-end */
                        margin-top: 50px;
                        padding-right: 5px;
                        /* bỏ margin phải */
                    }

                    .checkout-action .btn-submit {
                        background: #c91414;
                        color: #fff;
                        font-size: 16px;
                        font-weight: 600;
                        padding: 14px 70px;
                        border: none;
                        border-radius: 8px;
                        cursor: pointer;
                        transition: background 0.3s ease, transform 0.1s ease;
                        box-shadow: 0 3px 8px rgba(201, 20, 20, 0.25);
                    }

                    .checkout-action .btn-submit:hover {
                        background: #a90f0f;
                        transform: translateY(-2px);
                    }
                </style>

                <div class="checkout-action">
                    <a href="index.php?controller=cart" class="btn-back">
                        <i class="fa fa-shopping-cart"></i> Về giỏ hàng
                    </a>

                    <button type="submit" class="btn-submit">THANH TOÁN</button>
                </div>
    </form>
</div>
<script>
    document.getElementById('applyCouponBtn')?.addEventListener('click', function() {
        const code = document.getElementById('coupon_code').value.trim();
        if (code === '') {
            alert('Vui lòng nhập mã giảm giá!');
            return;
        }
        window.location.href = 'index.php?controller=order&action=applyCoupon&coupon_code=' + encodeURIComponent(code);
    });
</script>


<script>
    document.querySelector('form[action*="order&action=checkout"]').addEventListener("submit", function(e) {
        const selected = document.querySelector('input[name="payment_method"]:checked');
        if (selected && selected.value === "QR") {
            e.preventDefault();
            window.location.href = "qr/checkout.php";
        }
    });
</script>
<script>
    const couponInput = document.querySelector('.discount-input-row input[name="coupon_code"]');
    const applyBtn = document.querySelector('.discount-input-row button');

    if (couponInput && applyBtn) {
        // Khi trang load mà input đã có sẵn giá trị => set active
        if (couponInput.value.trim().length > 0) {
            applyBtn.classList.add('active');
        }

        // Theo dõi người dùng nhập vào
        couponInput.addEventListener('input', function() {
            if (this.value.trim().length > 0) {
                applyBtn.classList.add('active');
            } else {
                applyBtn.classList.remove('active');
            }
        });
    }
</script>
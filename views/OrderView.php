<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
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
        font-size: 15px;
        font-weight: 500;
        /* vừa phải thôi */
        color: #111;
        text-shadow: 0 0 0.8px #000;
        /* tạo viền mảnh để chữ nhìn đậm hơn */
        white-space: normal;
        /* Cho phép xuống dòng */
        word-wrap: break-word;
        /* Cắt chữ dài nếu cần */
        max-width: 350px;
        /* Giới hạn chiều rộng vùng tên */
        line-height: 1.4;
        /* Giãn dòng nhẹ cho dễ đọc */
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

    /* Tăng kích thước và làm nổi bật phần Tổng cộng */
    .order-summary .total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 2px solid #ddd;
        margin-top: 18px;
        padding-top: 14px;
        font-weight: 700;
        font-size: 20px;
        /* chữ “Tổng cộng:” lớn hơn */
        color: #222;
    }

    .order-summary .total span:first-child {
        font-size: 21px;
        color: #222;
        font-weight: 700;
    }

    .order-summary .total span:last-child {
        font-size: 24px;
        /* tiền to hơn rõ rệt */
        color: #e53935;
        /* đỏ đậm để nổi bật */
        font-weight: 600;
        text-shadow: 0 0 1px rgba(229, 57, 53, 0.4);
        transition: all 0.25s ease;
    }

    /* Khi tổng tiền thay đổi (vd: áp dụng mã giảm giá) */
    .order-summary .total span:last-child.updated {
        animation: totalHighlight 0.6s ease;
    }

    @keyframes totalHighlight {
        0% {
            transform: scale(1.05);
            color: #ff1744;
        }

        100% {
            transform: scale(1);
            color: #e53935;
        }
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

    .btn-back {
        background: #eee;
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

    .edit-btn {
        background: #0f9d58;
        /* màu xanh lá đậm */
        color: #fff;
        padding: 10px 13px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.25s ease;
    }

    /* Hiệu ứng khi hover */
    .edit-btn:hover {
        background: #0c7a44;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(15, 157, 88, 0.3);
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
                        <button type="button" id="editBtn" class="edit-btn">
                            Chỉnh sửa
                        </button>

                    </div>

                </div>

                <style>
                    .checkout-box.payment-box {
                        padding: 0 20px 20px;
                    }

                    .payment-box h3 {
                        color: #0f9d58;
                        /* xanh đồng bộ */
                        font-size: 21px;
                        font-weight: 600;
                    }

                    /* Bố cục danh sách phương thức */
                    .payment-methods {
                        display: flex;
                        flex-direction: column;
                        gap: 10px;
                    }

                    .payment-methods label {
                        display: flex;
                        align-items: center;
                        font-size: 16px;
                        gap: 10px;
                        cursor: pointer;
                        background: #fff;
                        border: 1.5px solid #eee;
                        border-radius: 10px;
                        padding: 10px 5px;
                        transition: all 0.25s ease;
                    }

                    .payment-methods label:hover {
                        border-color: #e53935;
                        box-shadow: 0 2px 6px rgba(229, 57, 53, 0.15);
                        transform: translateY(-1px);
                    }

                    .payment-methods input[type="radio"] {
                        accent-color: #e53935;
                        margin-right: 4px;
                    }

                    /* Icon riêng từng loại */
                    .cod-icon {
                        color: #2e7d32;
                        /* xanh tiền mặt */
                        font-size: 22px;
                    }



                    .qr-icon {
                        color: #000;
                        font-size: 22px;
                    }

                    .momo-icon {
                        color: #a50064;
                        font-size: 22px;
                    }

                    .visa-icon {
                        color: #1565c0;
                        font-size: 22px;
                    }

                    .momo-icon {
                        position: relative;
                        font-size: 30px;
                        color: #a50064;
                        /* màu MoMo */
                        width: 28px;
                        height: 28px;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                    }

                    /* chữ MoMo nằm chồng lên icon ví */
                    .momo-icon .momo-text {
                        position: absolute;
                        color: #fff;
                        font-size: 5px;
                        font-weight: 900;
                        text-transform: uppercase;
                        top: 58%;
                        left: 40%;
                        transform: translate(-50%, -50%);
                        pointer-events: none;
                        text-shadow: 0 0 1px rgba(255, 255, 255, 0.8);
                    }
                </style>
                <div class="checkout-box payment-box">
                    <h3>Phương thức thanh toán</h3>
                    <div class="payment-methods">
                        <label>
                            <input type="radio" name="payment_method" value="COD" checked>
                            <i class="fa-solid fa-money-bill-wave cod-icon"></i>


                            Thanh toán khi nhận hàng
                        </label>

                        <label>
                            <input type="radio" name="payment_method" value="QR">
                            <i class="fa-solid fa-qrcode qr-icon"></i>
                            Thanh toán bằng QR
                        </label>

                        <label>
                            <input type="radio" name="payment_method" value="Momo">
                            <i class="fa-solid fa-wallet momo-icon">
                                <span class="momo-text">MoMo</span>
                            </i>
                            Ví điện tử MoMo
                        </label>


                        <label>
                            <input type="radio" name="payment_method" value="Visa">
                            <i class="fa-solid fa-credit-card visa-icon"></i>
                            Thẻ Visa / MasterCard
                        </label>
                    </div>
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
                        <!-- Chỗ hiển thị mã giảm giá đã áp dụng -->
                        <div id="discountAppliedArea" style="display:none;"></div>

                        <hr style="border:0; border-top:1.5px solid #e0e0e0; margin:14px 0 8px 0;">
                        <div class="total"
                            style="display:flex; justify-content:space-between; font-weight:700; font-size:18px; color:#d35400;">
                            <span>Tổng cộng:</span>
                            <span style="color:#e50000;"><?php echo number_format($total, 0, ",", "."); ?>đ</span>
                        </div>

                    </div>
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
                            background: #db6464ff;
                            /* đỏ gạch nhạt đậm hơn */
                            color: #fff;
                            border: none;
                            border-radius: 6px;
                            padding: 8px 14px;
                            font-weight: 600;
                            font-size: 15px;
                            transition: all 0.25s ease;
                            box-shadow: 0 2px 4px rgba(239, 154, 154, 0.3);
                            opacity: 0.9;
                            cursor: not-allowed;
                            /* chưa nhập thì ko click được */
                        }

                        /* Khi người dùng nhập mã → đậm dần */
                        .discount-input-row button.active {
                            background: #c62828;
                            /* đỏ gạch chuẩn */
                            box-shadow: 0 3px 8px rgba(198, 40, 40, 0.4);
                            cursor: pointer;
                            opacity: 1;
                            transform: translateY(-1px);
                        }

                        /* Hover khi đã nhập mã */
                        .discount-input-row button.active:hover {
                            background: #b71c1c;
                            box-shadow: 0 4px 10px rgba(183, 28, 28, 0.5);
                        }


                        .discount-note {
                            font-size: 13px;
                            color: #888;
                            margin-top: 2px;
                        }
                    </style>
                    <div class="discount-code-box" id="discountSection">
                        <div class="discount-title">
                            <span class="discount-icon"><i class="fa-solid fa-tag"></i></span>
                            Bạn có mã giảm giá?
                            <a href="#" class="discount-link">Xem mã có sẵn</a>
                        </div>

                        <div id="discountInputArea">
                            <div class="discount-input-row">
                                <input type="text" id="coupon_code" placeholder="Nhập mã giảm giá...">
                                <button type="button" id="applyCouponBtn">Áp dụng</button>
                            </div>
                            <div id="coupon_message" class="discount-note">
                                Nhập mã giảm giá để được ưu đãi tốt nhất
                            </div>
                        </div>

                        <!-- Chỗ hiển thị mã giảm giá đã áp dụng -->

                    </div>

                    <!-- Nút hành động dưới đơn hàng -->
                    <style>
                        .checkout-actions {
                            display: flex;
                            justify-content: center;/
                            /* giỏ hàng trái, thanh toán phải */
                            align-items: center;
                            margin-top: 10px;
                            padding-top: 15px;
                            border-top: 1.5px solid #eee;
                        }

                        .checkout-actions a,
                        .checkout-actions button {
                            padding: 12px 22px;
                            border: none;
                            border-radius: 8px;
                            font-size: 16px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.25s ease;
                        }

                        /* Nút về giỏ hàng */
                        .checkout-actions .btn-back {
                            background: #f1f1f1;
                            color: #333;
                            border: 1px solid #ddd;
                        }

                        .checkout-actions .btn-back:hover {
                            background: #e6e6e6;
                            transform: translateY(-1px);
                        }

                        /* Nút thanh toán đỏ */
                        .checkout-actions .btn-submit {
                            background: #e53935;
                            color: #fff;
                            box-shadow: 0 2px 6px rgba(229, 57, 53, 0.3);
                            width: 90%;
                        }

                        .checkout-actions .btn-submit:hover {
                            background: #d32f2f;
                            transform: translateY(-1px);
                            box-shadow: 0 4px 10px rgba(229, 57, 53, 0.4);
                        }
                    </style>

                    <div class="checkout-actions">
                        <button type="submit" class="btn-submit">
                            Thanh toán
                        </button>
                    </div>


                </div>

            </div>
    </form>
</div>
<div id="toast-root"></div>
<script type="module" src="/KLTN/vite-project/dist/assets/index-DbYymmFw.js"></script>

<script>
    document.getElementById("applyCouponBtn").addEventListener("click", function() {
        const code = document.getElementById("coupon_code").value.trim();
        const msg = document.getElementById("coupon_message");

        if (code === "") {
            msg.textContent = "⚠️ Vui lòng nhập mã giảm giá!";
            msg.style.color = "red";
            return;
        }

        fetch("index.php?controller=order&action=applyCoupon", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: "coupon_code=" + encodeURIComponent(code),
            })
            .then((res) => res.json())
            .then((data) => {
                if (data.success) {
                    window.toastMessage = `Áp dụng mã ${data.code} thành công `;
                    window.toastType = "success";
                    window.dispatchEvent(new Event("toast-update"));
                    // Ẩn khu nhập mã + tiêu đề
                    document.getElementById("discountInputArea").style.display = "none";
                    const title = document.querySelector(".discount-title");
                    if (title) title.style.display = "none";

                    // Tính giảm giá
                    const totalSpan = document.querySelector(".total span:last-child");
                    let discountAmount = 0;
                    if (totalSpan) {
                        const oldTotal = parseFloat(totalSpan.textContent.replace(/[^\d]/g, ""));
                        discountAmount = Math.round(oldTotal * (data.discount_percent / 100));
                        const newTotal = oldTotal - discountAmount;
                        totalSpan.textContent = newTotal.toLocaleString("vi-VN") + "đ";
                    }

                    // Hiển thị thông tin mã giảm giá
                    const appliedHTML = `
                    <style>
                        .discount-applied-box {
                           

                            background: #fff5f5;
                            border: 1.5px solid #f8caca;
                            border-radius: 10px;
                            padding: 12px 14px;
                            margin-top: 15px; /* 👈 cách phí vận chuyển */
                            margin-bottom: 12px;
                            box-shadow: 0 2px 5px rgba(255, 0, 0, 0.05);
                            font-family: 'Inter', sans-serif;
                            transition: all 0.3s ease;
                            padding-left: 7px;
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

                    <div class="discount-applied-box">
                        <div class="discount-applied-header">
                            <div class="discount-left">
                                <i class="fa-solid fa-tag"></i>
                                <span class="code">${data.code}</span>
                                <span class="percent">-${data.discount_percent}%</span>
                            </div>
                            <a href="index.php?controller=order&action=removeCoupon" class="remove">&times;</a>
                        </div>
                        <div class="discount-applied-footer">
                 Bạn vừa tiết kiệm được <span class="amount">-${discountAmount.toLocaleString("vi-VN")}đ</span> với mã này 💝
                        </div>
                    </div>

                    <div style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 10px;
                        color: #e50000;
                        font-size: 16px;
                        font-weight: 500;
                    ">
                        <span>Giảm giá (${data.code}):</span>
                        <span style="font-weight: 600;">-${discountAmount.toLocaleString("vi-VN")}đ</span>
                    </div>
                `;

                    const appliedArea = document.getElementById("discountAppliedArea");
                    appliedArea.innerHTML = appliedHTML;
                    appliedArea.style.display = "block";
                } else {
                    msg.textContent = data.message || "❌ Mã không hợp lệ!";
                    msg.style.color = "red";
                }
            })
            .catch(() => {
                msg.textContent = "Lỗi hệ thống. Vui lòng thử lại!";
                msg.style.color = "red";
            });
    });
</script>


<script>
    document.querySelector("form").addEventListener("submit", function(e) {
        const selected = document.querySelector('input[name="payment_method"]:checked').value;

        // Nếu chọn QR thì chuyển sang trang tạo link PayOS
        if (selected === "QR") {
            e.preventDefault(); // Ngăn form gửi mặc định
            window.location.href = "https://lyda-rudish-gabriele.ngrok-free.dev/KLTN/qr/checkout.php";

        }
    });
</script>
<script>
    // Hiệu ứng đổi màu nút Áp dụng khi người dùng nhập mã
    const couponInput = document.getElementById("coupon_code");
    const applyBtn = document.getElementById("applyCouponBtn");

    couponInput.addEventListener("input", () => {
        const value = couponInput.value.trim();
        if (value.length > 0) {
            applyBtn.classList.add("active");
        } else {
            applyBtn.classList.remove("active");
        }
    });
</script>
<script>
    document.getElementById("editBtn").addEventListener("click", function() {
        // Khi click -> chuyển qua trang chỉnh sửa tài khoản
        window.location.href = "index.php?controller=account&action=edit&from=order";
    });
</script>
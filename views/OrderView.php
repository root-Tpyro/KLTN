<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>

<style>
    .checkout-container {
        display: grid;
        grid-template-columns: 58% 42%;
        gap: 20px;
        margin-top: 20px;
        align-items: start;
    }

    .order-summary h3 {
        font-size: 22px;
        /* chữ to hơn */
        font-weight: 700;
        /* đậm hơn */
        text-align: center;
        /* căn giữa */
    }

    .checkout-box {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
    }

    .checkout-box h3 {
        font-size: 18px;
        margin-bottom: 15px;
        border-bottom: 1px solid #eee;
        padding-bottom: 8px;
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
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-bottom: 15px;
        font-weight: 545;
        /* đậm hơn */
        font-size: 17px;
        /* chữ to hơn mặc định (14px) */
        color: #333;
        /* màu chữ rõ */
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
        color: #008000;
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
        margin-top: -20px;
        font-size: 20px;
        font-weight: 500;
        color: #666;
        /* chữ nhạt hơn */
    }

    /* Tiêu đề "Thông tin vận chuyển" */
    .shipping-box h3 {
        position: relative;
        font-size: 20px;
        color: #0f9d58;
        /* xanh đậm */
        font-weight: 600;
        top: -25px;
    }

    /* Tiêu đề "Đơn hàng của bạn" */
    .order-summary h3 {
        position: relative;
        font-size: 22px;
        color: #d35400;
        /* cam */
        font-weight: 700;
        text-align: center;
        top: -25px;
    }
</style>

<h2 class="checkout-title">
    Vui lòng kiểm tra thông tin và hoàn tất đơn hàng của bạn
</h2>


<div class="checkout-container">
    <!-- Cột trái: Thông tin vận chuyển + Thanh toán -->
    <div>
        <div class="checkout-box shipping-box">
            <h3>Thông tin vận chuyển</h3>
            <form>
                <label>Họ và tên *</label>
                <input type="text" name="fullname" required
                    value="<?php echo isset($customer->name) ? $customer->name : ''; ?>">

                <label>Email *</label>
                <input type="email" name="email" required
                    value="<?php echo isset($customer->email) ? $customer->email : ''; ?>">

                <label>Điện thoại *</label>
                <input type="tel" name="phone" required
                    value="<?php echo isset($customer->phone) ? $customer->phone : ''; ?>">

                <label>Địa chỉ giao hàng *</label>
                <input type="text" name="address" required
                    value="<?php echo isset($customer->address) ? $customer->address : ''; ?>">
            </form>
        </div>

        <div class="checkout-box" style="margin-top:20px;">
            <h3>Phương thức thanh toán</h3>
            <div class="payment-methods">
                <label><input type="radio" name="payment" checked> Thanh toán khi nhận hàng (COD)</label>
                <label><input type="radio" name="payment"> Chuyển khoản ngân hàng</label>
                <label><input type="radio" name="payment"> Ví điện tử MoMo</label>
                <label><input type="radio" name="payment"> ZaloPay</label>
            </div>
        </div>
    </div>

    <!-- Cột phải: Đơn hàng -->
    <div>
        <div class="checkout-box order-summary">
            <h3>Đơn hàng của bạn</h3>
            <div class="product">
                <span>Granola Healthy vị Chocolate</span>
                <span>42.000đ</span>
            </div>
            <div class="product">
                <span>Bánh hạnh nhân Keto</span>
                <span>250.000đ</span>
            </div>
            <div class="product">
                <span>Tạm tính:</span>
                <span>292.000đ</span>
            </div>
            <div class="product">
                <span>Thuế (VAT):</span>
                <span>0đ</span>
            </div>
            <div class="product">
                <span>Phí vận chuyển:</span>
                <span>0đ</span>
            </div>
            <div class="total">
                <span>Tổng cộng:</span>
                <span>292.000đ</span>
            </div>

            <div class="discount-code">
                <input type="text" placeholder="Nhập mã giảm giá...">
                <button>Áp dụng</button>
            </div>

            <div class="checkout-actions">
                <button class="btn-back">Về giỏ hàng</button>
                <button class="btn-submit">Xác nhận thanh toán</button>
            </div>
        </div>
    </div>
</div>
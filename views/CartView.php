<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>
<style>
    .cart-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-top: 20px;
        align-items: start;
    }

    /* Box chung cho cả 2 cột */
    .cart-box,
    .cart-right {
        border: 2px solid #eee;
        border-radius: 6px;
        background: #fff;
        padding-right: 20px;
    }

    /* Tiêu đề */
    .cart-title,
    .cart-right-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        border-bottom: 1px solid #ddd;
        height: 60px;

    }

    .cart-title h2 {
        margin-left: 10px;
        /* thêm khoảng cách bên phải */
        font-size: 24px;
        /* to hơn */
        font-weight: bold;
        color: #222;
    }

    /* Thông tin đơn hàng (bên phải) */
    .cart-right-title h2 {
        margin-left: 10px;
        /* thêm khoảng cách bên phải */
        font-size: 21px;
        /* nhỏ hơn */
        font-weight: 600;
        color: #333;
    }

    .cart-title span {
        font-size: 14px;
        color: #555;
    }

    .cart-title b {
        color: #FF6600;
    }

    /* phần thana */
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 15px;
        border-bottom: 1px solid #eee;
        position: relative;
        gap: 20px;
    }

    .cart-remove {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #f2f2f2;
        color: #666;
        font-size: 12px;
        padding: 2px 6px;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.2s;
    }

    .cart-remove:hover {
        background: #FF6600;
        color: #fff;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 1;
    }

    .product-info img {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fff;
    }

    .product-detail {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .cart-item-name {
        font-size: 15px;
        font-weight: 600;
        color: #222;
        line-height: 1.4;
        text-decoration: none;
    }

    .cart-item-name:hover {
        color: #FF6600;
    }

    .cart-item-oldprice {
        font-size: 14px;
        color: #888;
        text-decoration: line-through;
    }

    .product-right {
        text-align: right;
        min-width: 170px;
    }

    .cart-item-total {
        font-size: 16px;
        font-weight: bold;
        color: #000;
        margin-bottom: 8px;
    }

    .cart-item-qty {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 6px;
    }

    .qty-btn {
        display: inline-block;
        width: 28px;
        height: 28px;
        border: 1px solid #ccc;
        border-radius: 4px;
        text-align: center;
        line-height: 26px;
        cursor: pointer;
        font-size: 16px;
        background: #f9f9f9;
        transition: all 0.2s ease;
    }

    .qty-btn:hover {
        background: #FF6600;
        color: #fff;
        border-color: #FF6600;
    }

    .cart-item-qty input {
        width: 40px;
        text-align: center;
        border: 1px solid #ccc;
        border-radius: 4px;
        height: 28px;
        font-size: 14px;
    }
</style>

<div class="container">
    <div class="cart-container">

        <!-- ==== Cột trái ==== -->
        <div class="cart-box">
            <div class="cart-title">
                <h2>Giỏ hàng của bạn</h2>
                <span>Bạn đang có <b><?php echo $this->cartNumber(); ?></b> sản phẩm trong giỏ hàng</span>
            </div>
            <!-- Nội dung giỏ hàng -->

            <?php foreach ($_SESSION["cart"] as $product): ?>
                <div class="cart-item">
                    <!-- Nút Xóa -->
                    <a href="index.php?controller=cart&action=remove&id=<?php echo $product['id']; ?>" class="cart-remove">Xóa</a>

                    <!-- Trái: Ảnh + tên + giá gốc -->
                    <div class="product-info">
                        <a href="index.php?controller=products&action=detail&id=<?php echo $product['id']; ?>">
                            <img src="assets/upload/products/<?php echo $product['photo']; ?>" alt="<?php echo $product['name']; ?>">
                        </a>
                        <div class="product-detail">
                            <a href="index.php?controller=products&action=detail&id=<?php echo $product['id']; ?>" class="cart-item-name">
                                <?php echo $product['name']; ?>
                            </a>
                            <?php if (!empty($product['old_price'])): ?>
                                <div class="cart-item-oldprice">
                                    <?php echo number_format($product['old_price']); ?>₫
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Phải: Thành tiền + số lượng -->
                    <div class="product-right">
                        <div class="cart-item-total">
                            <?php echo number_format($product['number'] * $product['price']); ?>₫
                        </div>
                        <div class="cart-item-qty">
                            <a href="index.php?controller=cart&action=minus&id=<?php echo $product['id']; ?>" class="qty-btn">−</a>
                            <input type="text" value="<?php echo $product['number']; ?>" readonly>
                            <a href="index.php?controller=cart&action=plus&id=<?php echo $product['id']; ?>" class="qty-btn">+</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>


        </div>

        <!-- ==== Cột phải ==== -->
        <div class="cart-right">
            <div class="cart-right-title">
                <h2>Thông tin đơn hàng</h2>
            </div>
            <!-- Nội dung đơn hàng -->
        </div>

    </div>
</div>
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
        color: #000;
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
        top: 7px;
        left: 7px;
        width: 19px;
        /* chiều rộng */
        height: 19px;
        /* chiều cao bằng nhau */
        background: #7d869c;
        color: #f2f2f2;
        font-size: 8px;
        display: flex;
        /* canh giữa nội dung */
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        /* tròn 100% */
        text-decoration: none;
        transition: 0.2s;
    }

    .cart-remove:hover {
        /* background: #FF6600;
        color: #fff; */
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 1;
    }

    .product-info img {
        width: 80px;
        height: 75px;
        object-fit: cover;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fff;
    }

    .product-detail {
        margin-bottom: 25px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .cart-item-name {
        font-size: 15px;

        color: #222;
        line-height: 1.4;
        text-decoration: none;
    }

    .cart-item-price {

        color: #9aa3b1;
        /* nhạt hơn #6c7a89 */
        /* xám xanh giống ảnh */
        font-weight: 600;
        /* hơi đậm một chút */
        font-size: 14px;
        /* vừa phải */

        /* giãn chữ nhẹ giống mẫu */


    }

    .cart-item-name:hover {
        color: #010000fd;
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

    /* nut tang giam */

    .cart-item-qty {
        display: inline-flex;
        border: 1px solid #ddd;
        border-radius: 4px;
        overflow: hidden;
        height: 32px;
    }

    .cart-item-qty .qty-btn:first-child {
        border-right: 1px solid #ddd;
    }

    .cart-item-qty .qty-btn:last-child {
        border-left: 1px solid #ddd;
    }

    .cart-item-qty input {
        width: 30px;
        text-align: center;
        border: none;
        outline: none;
        font-size: 14px;
    }

    .cart-item-qty .qty-btn {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #666;
        /* đen mờ hơn */
        background: #f9f9f9;
        border: none;
        cursor: pointer;
        text-decoration: none;
        user-select: none;
    }

    .cart-item-qty .qty-btn:hover {
        background: #eee;
    }
</style>

<div class="container">
    <div class="cart-container">

        <!-- ==== Cột trái ==== -->
        <div class="cart-box">
            <div class="cart-title">
                <h2>Giỏ hàng của bạn</h2>
                <span>Bạn đang có <b><?php echo $this->cartNumber(); ?> sản phẩm</b> trong giỏ hàng</span>

            </div>
            <!-- Nội dung giỏ hàng -->

            <?php foreach ($_SESSION["cart"] as $product): ?>
                <div class="cart-item">
                    <!-- Nút Xóa -->
                    <a href="index.php?controller=cart&action=delete&id=<?php echo $product['id']; ?>" class="cart-remove">Xóa</a>

                    <!-- Trái: Ảnh + tên + giá gốc -->
                    <div class="product-info">
                        <a href="index.php?controller=products&action=detail&id=<?php echo $product['id']; ?>">
                            <img src="assets/upload/products/<?php echo $product['photo']; ?>" alt="<?php echo $product['name']; ?>">
                        </a>
                        <div class="product-detail">
                            <a href="index.php?controller=products&action=detail&id=<?php echo $product['id']; ?>"
                                class="cart-item-name">
                                <?php echo $product['name']; ?>
                            </a>

                            <!-- Chỉ hiển thị giá giảm (đã tính sẵn trong session) -->
                            <div class="cart-item-price">
                                <?php echo number_format($product['price']); ?> VNĐ
                            </div>
                        </div>


                    </div>

                    <!-- Phải: Thành tiền + số lượng -->
                    <div class="product-right">
                        <div class="cart-item-total">
                            <?php echo number_format($product['number'] * $product['price']); ?> VNĐ
                        </div>
                        <div class="cart-item-qty">
                            <button class="qty-btn minus" data-id="<?php echo $product['id']; ?>">−</button>
                            <input type="text" value="<?php echo $product['number']; ?>" readonly>
                            <button class="qty-btn plus" data-id="<?php echo $product['id']; ?>">+</button>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>


        </div>

        <!-- ==== Cột phải ==== -->
        <style>
            .cart-summary {
                padding: 15px;
                border-top: 1px solid #eee;
            }

            .summary-total {
                font-size: 16px;
                font-weight: 600;
                margin-bottom: 15px;
                display: flex;
                justify-content: space-between;
            }

            .summary-total span {
                font-size: 20px;
                font-weight: bold;
                color: #e50000;
                /* đỏ nổi bật */
            }

            .summary-note {
                font-size: 14px;
                color: #555;
                margin-bottom: 20px;
                padding-left: 18px;
                line-height: 1.5;
            }

            .checkout-btn {
                display: block;
                text-align: center;
                background: #e50000;
                color: #fff;
                font-size: 16px;
                font-weight: bold;
                padding: 12px 0;
                border-radius: 4px;
                text-decoration: none;
                transition: 0.2s;
            }

            .checkout-btn:hover {
                background: #c40000;
            }
        </style>
        <!-- ==== Cột phải ==== -->
        <div class="cart-right">
            <div class="cart-right-title">
                <h2>Thông tin đơn hàng</h2>
            </div>

            <div class="cart-summary">
                <p class="summary-total">
                    Tổng tiền:
                    <span><?php echo number_format($this->cartTotal()); ?> VNĐ</span>
                </p>

                <ul class="summary-note">
                    <li>Phí vận chuyển sẽ được tính ở trang thanh toán.</li>
                    <li>KHÔNG nhận hàng trong trường hợp kiện hàng không còn nguyên vẹn, bể vỡ.</li>
                </ul>

                <a href="index.php?controller=order" class="checkout-btn">ĐẶT HÀNG</a>
            </div>
        </div>

    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".qty-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                let id = this.dataset.id;
                let parent = this.closest(".cart-item");
                let input = parent.querySelector("input");
                let currentQty = parseInt(input.value);

                // xác định tăng hay giảm
                let newQty = currentQty;
                if (this.classList.contains("plus")) {
                    newQty++;
                } else if (this.classList.contains("minus") && currentQty > 1) {
                    newQty--;
                }

                // gọi AJAX
                fetch("index.php?controller=cart&action=updateQty", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: "id=" + id + "&qty=" + newQty
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === "success") {
                            // cập nhật lại input số lượng
                            input.value = data.qty;

                            //   cập nhật thành tiền sản phẩm
                            parent.querySelector(".cart-item-total").innerText = data.lineTotal + " VNĐ";

                            // cập nhật tổng tiền giỏ
                            document.querySelector(".summary-total span").innerText = data.cartTotal + " VNĐ";

                            // cập nhật số sản phẩm trong title
                            document.querySelector(".cart-title span b").innerText = data.cartNumber + " sản phẩm";
                        }
                    })
                    .catch(err => console.error(err));
            });
        });
    });
</script>
<?php
$toastMessage = $_SESSION['toast_message'] ?? null;
unset($_SESSION['toast_message']);
?>
<script>
    window.toastMessage = <?= json_encode($toastMessage) ?>;
    // Không cần window.toastType nữa, vì React mặc định là 'success'
</script>

<div id="toast-root"></div>
<script type="module" src="/KLTN/vite-project/dist/assets/index-DbYymmFw.js"></script>
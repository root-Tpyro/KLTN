<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --primary: #f8e21c;
        --bg: #fafafa;
        --text: #333;
        --border: #ddd;
        --danger: #dc3545;
        --success: #28a745;
        --warning: #ffc107;
    }

    .order-history-container {
        background: var(--bg);
        padding: 20px 0 40px;

        /* 👉 Căn giữa toàn khung */
    }

    /* Tabs: cho cùng độ rộng với order-card */
    .order-tabs {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        text-align: center;
        border-bottom: 2px solid #eee;
        margin: 0 auto 25px;
        width: 70%;
        /* <-- thêm dòng này */
        margin-left: 200px !important;
        /* tránh quá rộng trên màn lớn */
        font-size: 17px;
    }

    /* Cột trong bảng: thu hẹp Tên sản phẩm */
    .order-table th:nth-child(2),
    .order-table td:nth-child(2) {
        width: 50%;
        height: 40px;
        /* ngắn lại, tùy có thể giảm xuống 35% nếu cần */
    }

    /* Cân lại các cột khác cho đẹp */
    /* Chia tỷ lệ hợp lý hơn */


    .order-table th:nth-child(1),
    .order-table td:nth-child(1) {
        width: 10%;
        /* Hình ảnh */
        text-align: center;
    }


    .order-header {
        display: flex;
        align-items: center;
    }

    .order-header .view-btn {
        margin-left: auto;
        background: #ff8a00;
        padding: 8px 16px;
        border-radius: 20px;
        color: #fff;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }



    /* Dịch nhẹ sang trái cho trạng thái Chờ xác nhận */
    .order-header .status.warning {
        margin-right: 16px;
        /* bớt sát mép phải */
    }

    /*  */

    .order-tab {
        padding: 12px 0;
        font-weight: 600;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        color: #555;
        transition: all 0.25s;
    }

    .order-tab.active {
        color: #000;
        border-color: var(--primary);
    }


    /* Card đơn hàng */
    .order-card {
        width: 70%;
        margin: 0 auto 25px;
        border: 1px solid #eee;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        /* đổ bóng nhẹ */
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        /* nổi lên nhẹ khi hover */
    }


    .order-header {
        display: flex;

        padding: 12px 18px;
        background: #fafafa;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
    }

    /* --- STATUS BADGE --- */

    .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 500;
        text-transform: none !important;
        margin-left: 10px;
        margin-bottom: 25px;
        margin-right: 10px;
    }



    /* Giữ lại màu chữ theo trạng thái */
    /* Pending */
    .status.yellow {
        background: #fff5c8;
        border: 1px solid #ffd97a;
        color: #8a6b00;
    }

    /* Đã xác nhận */
    .status.blue {
        background: #e6f0ff;
        border: 1px solid #99baff;
        color: #004fa3;
    }

    /* Đang giao */
    .status.green {
        background: #e8ffe8;
        border: 1px solid #9beb9b;
        color: #0a6c1e;
    }

    /* Đã giao */
    .status.teal {
        background: #f3e8ff;
        border: 1px solid #c5a8ff;
        color: #5e1db8;
    }

    /* Đã hủy */
    .status.gray {
        background: #eee;
        border: 1px solid #bbb;
        color: #555;
    }



    /* Nếu có nút hủy, giữ cho layout không xô lệch */
    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 15px;
        border-top: 1px solid #eee;
    }

    .order-header .status {
        text-transform: uppercase;
        font-size: 14px;
        font-weight: 600;
    }

    /* Bảng sản phẩm */
    table.order-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    .order-table th,
    .order-table td {
        border-bottom: 2px solid #ddd;
    }


    .order-table th {
        background: #f9f9f9;
        font-weight: 600;
    }

    .order-table img {
        width: 60px;
        height: 60px;
        border-radius: 8px;
    }

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 18px;
        border-top: 1px solid #eee;
    }

    /* Khi không có nút hủy, canh phần tổng tiền sang phải */
    .order-footer .order-total {
        margin-left: auto;
        /* đẩy sang phải */
    }


    .btn-cancel {
        background: #e50000;
        /* đỏ tươi, mạnh */
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(229, 0, 0, 0.25);
        transition: 0.25s;
    }

    .btn-cancel:hover {
        background: #b80000;
        /* đỏ đậm hơn khi hover */
        box-shadow: 0 4px 10px rgba(229, 0, 0, 0.35);
        transform: translateY(-1px);
    }


    .order-total {
        text-align: right;
        font-size: 15px;
        line-height: 1.6;
    }

    .order-total span {
        display: block;
    }

    .order-total .total {
        font-weight: 750;
        /* siêu đậm */
        color: #e60023;
        /* đỏ đậm hơn */
        font-size: 21px;
    }

    .order-total .total .value {
        font-size: 23px;
        /* chữ to rõ */
        font-weight: 700;
        /* đậm tối đa */
        color: #e60023;
        /* cùng tông đỏ */
        text-shadow: 0 0 3px #ffcccc;
        /* ánh sáng đỏ nhẹ */
    }

    .order-table td:nth-child(2) {
        text-align: left;
        vertical-align: middle;
        padding-left: 10px;
    }

    /* Làm tên sản phẩm đen và đậm hơn */
    .order-table td:nth-child(2) .product-name {
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 100%;
        font-weight: 550;
        /* tăng độ đậm */
        color: #111;
        /* đậm màu hơn #333 */

    }

    /* 👉 Cột tiền (thành tiền) */
    .order-table th:nth-child(3),
    .order-table td:nth-child(3) {
        width: 20%;
        text-align: right;
        padding-right: 18px;
        font-weight: 600;
        color: #111;
        font-size: 15px;
    }

    /* Làm giá nổi bật hơn */
    .order-table td:nth-child(3) {
        color: #e60023;
        /* đỏ đậm */
        font-weight: 500;
        font-size: 16px;
    }

    .order-table td:nth-child(2) .product-name span {
        display: block;
        margin-top: 6px;
        font-size: 14px;
        color: #777;
    }


    /* Tăng khoảng cách giữa các sản phẩm */
    .order-table tr td {
        padding-top: 14px;
        padding-bottom: 14px;
        border-bottom: 2px solid #ddd;
    }

    /* Khung cho ảnh */
    .product-thumb {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        border: 1px solid #eee;
        /* khung xung quanh ảnh */
        border-radius: 8px;
        width: 80px;
        /* chiều ngang khung ảnh */
        height: 80px;
        /* chiều cao khung ảnh */
        box-sizing: border-box;
        background: #fff;
        margin: 0 auto;
    }

    /* Ảnh bên trong khung */
    .product-thumb img {
        max-width: 64px;
        max-height: 64px;
        object-fit: contain;
        display: block;
    }

    /* Thông tin sản phẩm (tên + số lượng) */
    .product-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 100%;
        padding-left: 12px;
    }

    .product-info .name {
        font-weight: 600;
        color: var(--text);
        line-height: 1.2;
    }

    /* số lượng xuống dòng, màu nhạt */
    .product-info .qty {
        display: block;
        margin-top: 6px;
        color: #888;
        font-size: 14px;
    }

    /* Hàng sản phẩm: border dày hơn */
    .order-table tbody tr {
        border-bottom: 2px solid #ddd;
    }

    /* Cột ảnh: canh giữa và cho khoảng trống */
    .order-table td:nth-child(1) {
        text-align: center;
        vertical-align: middle;
        padding: 12px;
    }

    .order-title {
        color: #000;
        /* đen */
        font-weight: 700;
        font-size: 16px;
        letter-spacing: 0.3px;
    }

    .order-id {
        color: #000;
        /* đen */
    }

    .order-date {
        font-size: 14px;
        color: #666;
        margin-top: 10px;
        /* tăng khoảng cách */

        position: relative;
        top: 4px;
        /* dịch xuống nhẹ */
    }

    .no-orders {
        display: none;
        text-align: center;
        padding: 70px 0;
        color: #666;
        font-size: 18px;
        font-weight: 500;
    }

    .no-orders i {
        font-size: 68px;
        margin-bottom: 15px;
        color: #1e90ff;
        /* xanh nhẹ */
        /* 🌟 vàng chủ đạo (#f8e21c) */
        opacity: 0.85;
    }

    .no-orders p {
        margin-top: 10px;
        font-size: 18px;
        color: #333;
        font-weight: 600;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

</style>
<div class="order-history-container">
    <div class="order-tabs">
        <div class="order-tab active" data-status="all">
            <i class="fa-solid fa-list"></i> Tất cả
        </div>
        <div class="order-tab" data-status="pending">
            <i class="fa-regular fa-clock"></i> Chờ xác nhận
        </div>
        <div class="order-tab" data-status="processing">
            <i class="fa-solid fa-circle-check"></i> Đã xác nhận
        </div>
        <div class="order-tab" data-status="shipping">
            <i class="fa-solid fa-truck-fast"></i> Đang giao hàng
        </div>
        <div class="order-tab" data-status="completed">
            <i class="fa-solid fa-box-open"></i> Đã giao
        </div>
        <div class="order-tab" data-status="canceled">
            <i class="fa-solid fa-ban"></i> Đã hủy
        </div>
    </div>

    <div class="no-orders" style="display:none;">
        <i class="fa-solid fa-box-open"></i>
        <p>Bạn chưa có đơn hàng nào</p>
    </div>

    <?php foreach ($orders as $o): ?>
        <div class="order-card" data-status="<?php echo $o->status; ?>">

            <div class="order-header">
                <div class="left-info">
                    <div class="order-title">
                        ĐƠN HÀNG: <span class="order-id">#<?php echo $o->id; ?></span>
                    </div>
                    <div class="order-date">
                        <i class="fa-regular fa-calendar"></i>
                        lúc <?php echo date("H:i j \\t\\há\\n\\g n, Y", strtotime($o->create_at)); ?>
                    </div>

                </div>

                <div class="status 
        <?php
        echo match ($o->status) {
            'pending' => 'yellow',
            'processing' => 'blue',
            'shipping' => 'green',
            'completed' => 'teal',
            'canceled' => 'gray',
            default => 'neutral'
        };
        ?>">
                    <?php
                    switch ($o->status) {
                        case 'pending':
                            echo 'Chờ xác nhận';
                            break;
                        case 'processing':
                            echo 'Đã xác nhận';
                            break;
                        case 'shipping':
                            echo 'Đang giao hàng';
                            break;
                        case 'completed':
                            echo 'Đã giao';
                            break;
                        case 'canceled':
                            echo 'Đã hủy';
                            break;
                        default:
                            echo 'Khác';
                    }

                    ?>
                </div>
                <a href="index.php?controller=orderdetail&id=<?php echo $o->id; ?>" class="view-btn">
                    <i class="fa-regular fa-eye"></i> Xem chi tiết
                </a>
            </div>

            <div class="order-body">
                <table class="order-table">

                    <tbody>

                        <?php $i = 1;
                        foreach ($o->products as $p): ?>
                            <tr>

                                <td>
                                    <div class="product-thumb">
                                        <img src="assets/upload/products/<?php echo $p->photo; ?>">
                                    </div>
                                </td>

                                <td>
                                    <div class="product-name">
                                        <?php echo $p->name; ?>
                                        <span>x<?php echo $p->quantity; ?></span>
                                    </div>
                                </td>


                                <td><?php echo number_format($p->price * $p->quantity); ?>₫</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <style>
                .order-total {
                    display: inline-block;
                    text-align: right;
                    font-size: 15px;
                    line-height: 1.8;

                    border-radius: 6px;
                    padding: 1px 16px;
                    background: #fff;
                    min-width: 260px;
                }

                .order-total .row {
                    display: grid;
                    grid-template-columns: 150px auto;
                    /* label - value */
                    align-items: center;
                }

                .order-total .label {
                    text-align: left;
                    color: #333;
                }

                .order-total .value {
                    text-align: right;
                    color: #000;
                    font-weight: 500;
                }

                /* 🌿 Màu xanh lá cho dòng mã giảm giá */
                /* 🌿 Màu xanh lá cho dòng mã giảm giá */
                .order-total .row.discount .label,
                .order-total .row.discount .value {
                    color: #28a745;
                    /* xanh lá */
                }
            </style>
            <?php
            // tính tổng tiền sản phẩm trước giảm (nếu chưa được tính ở controller)
            $totalBefore = 0;
            if (!empty($o->products)) {
                foreach ($o->products as $p) {
                    $totalBefore += ($p->price ?? 0) * ($p->quantity ?? ($p->number ?? 0));
                }
            }
            $discount_percent = !empty($o->discount_percent) ? (float)$o->discount_percent : 0;
            $discount_amount = ($discount_percent > 0) ? round($totalBefore * $discount_percent / 100) : 0;
            ?>

            <div class="order-footer">
                <?php if ($o->status == 'pending'): ?>
                    <button class="btn-cancel" onclick="cancelOrder(<?php echo $o->id; ?>)">Hủy đơn hàng</button>
                <?php endif; ?>

                <div class="order-total">
                    <div class="row">
                        <span class="label">Tạm tính</span>
                        <span class="value"><?php echo number_format($totalBefore, 0, ',', '.'); ?>₫</span>
                    </div>




                    <div class="row">
                        <span class="label">Phí vận chuyển</span>
                        <span class="value"><?php echo number_format($o->ship_fee ?? 0); ?>₫</span>
                    </div>
                    <?php if ($discount_amount > 0): ?>
                        <?php if ($discount_amount > 0): ?>
                            <div class="row discount">
                                <span class="label">Mã giảm giá (-<?php echo (int)$discount_percent; ?>%)</span>
                                <span class="value">- <?php echo number_format($discount_amount, 0, ',', '.'); ?>₫</span>
                            </div>
                        <?php endif; ?>

                    <?php endif; ?>
                    <div class="row total">
                        <span class="label">Tổng cộng</span>
                        <span class="value"><?php echo number_format($o->total_price); ?>₫</span>
                    </div>
                </div>

            </div>
        </div>
    <?php endforeach; ?>
</div>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const tabs = document.querySelectorAll(".order-tab");
        const cards = document.querySelectorAll(".order-card");
        const noOrders = document.querySelector(".no-orders");

        tabs.forEach(tab => {
            tab.addEventListener("click", () => {
                tabs.forEach(t => t.classList.remove("active"));
                tab.classList.add("active");

                const status = tab.dataset.status;
                let hasOrder = false;

                cards.forEach(card => {
                    if (status === "all" || card.dataset.status === status) {
                        card.style.display = "block";
                        hasOrder = true;
                    } else {
                        card.style.display = "none";
                    }
                });

                // 👉 Hiện / ẩn khối thông báo “Bạn chưa có đơn hàng nào”
                if (!hasOrder) {
                    noOrders.style.display = "block";
                } else {
                    noOrders.style.display = "none";
                }
            });
        });

        // Khi mới vào trang, nếu không có đơn nào luôn (tất cả bị ẩn)
        const hasAnyOrder = Array.from(cards).some(card => card.style.display !== "none");
        if (!hasAnyOrder) {
            noOrders.style.display = "block";
        }
    });
</script>

<script>
    function cancelOrder(orderId) {
        Swal.fire({
            title: "Xác nhận hủy đơn hàng?",
            text: "Sau khi hủy, đơn hàng sẽ không thể khôi phục!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Đồng ý",
            cancelButtonText: "Thoát",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = `index.php?controller=orderhistory&action=cancel&id=${orderId}`;
            }
        });
    }
</script>
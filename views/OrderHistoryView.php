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
    }

    /* Tabs: cho cùng độ rộng với order-card */
    .order-tabs {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        text-align: center;
        border-bottom: 2px solid #eee;
        margin: 0 auto 25px;
        width: 90%;
        /* <-- thêm dòng này */
        max-width: 1200px;
        /* tránh quá rộng trên màn lớn */
    }

    /* Cột trong bảng: thu hẹp Tên sản phẩm */
    .order-table th:nth-child(3),
    .order-table td:nth-child(3) {
        width: 40%;
        height: 40px;
        /* ngắn lại, tùy có thể giảm xuống 35% nếu cần */
    }

    /* Cân lại các cột khác cho đẹp */
    /* Chia tỷ lệ hợp lý hơn */
    .order-table th:nth-child(1),
    .order-table td:nth-child(1) {
        width: 6%;
        /* STT */
        text-align: center;
    }

    .order-table th:nth-child(2),
    .order-table td:nth-child(2) {
        width: 10%;
        /* Hình ảnh */
        text-align: center;
    }


    .order-table th:nth-child(4),
    .order-table td:nth-child(4) {
        width: 20%;
        /* Ngày đặt */
        text-align: center;
    }


    .order-table td:nth-child(5) {
        color: var(--danger);
        font-weight: 500;
        width: 15%;
        /* Thành tiền */
        text-align: center;
    }

    /* Dịch nhẹ sang trái cho trạng thái Chờ xác nhận */
    .order-header .status.warning {
        margin-right: 16px;
        /* bớt sát mép phải */
    }

    .order-table th:nth-child(5),
    .order-table td:nth-child(5) {

        width: 15%;
        /* Thành tiền */
        text-align: center;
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
        width: 90%;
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
        justify-content: space-between;
        padding: 12px 18px;
        background: #fafafa;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
    }


    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eee;
        padding: 10px 15px;
        background: #fff;
    }

    /* --- STATUS BADGE --- */
    .status {
        display: inline-block;
        min-width: 120px;
        /* giữ cố định chiều ngang để không bị lệch */
        text-align: center;
        font-weight: 600;
        text-transform: uppercase;
        border-radius: 20px;
        padding: 4px 10px;
        font-size: 13px;
    }

    /* Màu từng trạng thái */
    .status.yellow {
        color: #b8860b;
        background: #fff7da;
        border: none;
    }

    .status.blue {
        color: #0d6efd;
        background: #e9f2ff;
        border: none;
    }

    .status.green {
        color: #1e7e34;
        background: #e6f9ec;
        border: none;
    }

    .status.teal {
        color: #6f42c1;
        background: #f3e8ff;
        border: none;
    }

    .status.gray {
        color: #555;
        background: #f5f5f5;
        border: none;
    }


    .status.neutral {
        color: #555;
        background: #f9f9f9;
        border: 1px solid #d6b3ff;
    }

    /* Nếu có nút hủy, giữ cho layout không xô lệch */
    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 15px;
        border-top: 1px solid #eee;
    }

    .btn-cancel {
        background: #ffeded;
        color: #dc3545;
        border: 1px solid #dc3545;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-cancel:hover {
        background: #dc3545;
        color: white;
    }

    .order-total {
        text-align: right;
        line-height: 1.6;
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
        background: #ff4d4f;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(255, 77, 79, 0.3);
        transition: 0.25s;
    }

    .btn-cancel:hover {
        background: #d9363e;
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

    .order-total .total-price {
        display: inline-block;
        margin-top: 6px;
        padding: 6px 12px;
        background: #fff5f5;
        border: 1px solid #ffcccc;
        border-radius: 6px;
        font-weight: 700;
        color: #d00;
        font-size: 20px;
    }




    .order-table td:nth-child(3) {
        text-align: left;
        vertical-align: middle;
        padding-left: 10px;
    }

    /* Làm tên sản phẩm đen và đậm hơn */
    .order-table td:nth-child(3) .product-name {
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 100%;
        font-weight: 550;
        /* tăng độ đậm */
        color: #111;
        /* đậm màu hơn #333 */

    }


    .order-table td:nth-child(3) .product-name span {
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
    .order-table td:nth-child(2) {
        text-align: center;
        vertical-align: middle;
        padding: 12px;
    }

    .order-title {
        color: #0056b3;
        font-weight: 700;
        font-size: 16px;
        letter-spacing: 0.3px;
    }

    .order-id {
        color: #e60023;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


<div class="order-history-container">
    <div class="order-tabs">
        <div class="order-tab active" data-status="all">Tất cả</div>
        <div class="order-tab" data-status="pending">Chờ xác nhận</div>
        <div class="order-tab" data-status="processing">Đã xác nhận</div>
        <div class="order-tab" data-status="shipping">Đang giao hàng</div>
        <div class="order-tab" data-status="completed">Đã giao</div>
        <div class="order-tab" data-status="canceled">Đã hủy</div>
    </div>

    <?php foreach ($orders as $o): ?>
        <div class="order-card" data-status="<?php echo $o->status; ?>">

            <div class="order-header">
                <div class="order-title">
                    ĐƠN HÀNG: <span class="order-id">#<?php echo $o->id; ?></span>
                </div>

                <div class="status 
    <?php
        echo match ($o->status) {
            'pending' => 'yellow',       // chờ xác nhận
            'processing' => 'blue',      // đã xác nhận
            'shipping' => 'green',       // đang giao
            'completed' => 'teal',       // đã giao
            'canceled' => 'gray',       // đã hủy
            default => 'neutral'
        };
    ?>">
                    <?php
                    switch ($o->status) {
                        case 'pending':
                            echo 'CHỜ XÁC NHẬN';
                            break;
                        case 'processing':
                            echo 'ĐÃ XÁC NHẬN';
                            break;
                        case 'shipping':
                            echo 'ĐANG GIAO HÀNG';
                            break;
                        case 'completed':
                            echo 'ĐÃ GIAO';
                            break;
                        case 'canceled':
                            echo 'ĐÃ HỦY';
                            break;
                        default:
                            echo 'KHÁC';
                    }
                    ?>
                </div>


            </div>

            <div class="order-body">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Hình ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Ngày đặt</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        foreach ($o->products as $p): ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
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

                                <td><?php echo date("d/m/Y", strtotime($o->create_at)); ?></td>
                                <td><?php echo number_format($p->price * $p->quantity); ?>₫</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="order-footer">
                <?php if ($o->status == 'pending'): ?>
                    <button class="btn-cancel" onclick="cancelOrder(<?php echo $o->id; ?>)">Hủy đơn hàng</button>
                <?php endif; ?>

                <div class="order-total">
                    <span>Mã giảm giá: <?php echo $o->discount_code ?? 'Không có'; ?></span>
                    <span>Phí ship: <?php echo number_format($o->ship_fee ?? 39000); ?>₫</span>
                    <span class="total-price">Tổng tiền: <?php echo number_format($o->total_price); ?>₫</span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const tabs = document.querySelectorAll(".order-tab");
        const cards = document.querySelectorAll(".order-card");

        tabs.forEach(tab => {
            tab.addEventListener("click", () => {
                // Xóa active cũ
                tabs.forEach(t => t.classList.remove("active"));
                tab.classList.add("active");

                const status = tab.dataset.status;

                cards.forEach(card => {
                    // Nếu "Tất cả" thì hiện hết
                    if (status === "all" || card.dataset.status === status) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });
        });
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
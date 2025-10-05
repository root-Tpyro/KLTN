<?php
$this->layoutPath = "LayoutTTrong.php";
?>

<style>
    .order-detail-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 28px;
        background: #f8fafc;
        border-radius: 18px;
        box-shadow: 0 6px 32px rgba(0, 0, 0, 0.08);
        font-family: "Segoe UI", Tahoma, sans-serif;
    }

    .order-detail-header {
        font-size: 24px;
        font-weight: bold;
        color: #0d6efd;
        margin-bottom: 18px;
        text-align: center;
    }

    .order-detail-info p {
        font-size: 16px;
        margin: 8px 0;
    }

    .order-detail-info strong {
        color: #0d6efd;
    }

    .order-detail-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.04);
        margin-top: 18px;
    }

    .order-detail-table th,
    .order-detail-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
        font-size: 15px;
    }

    .order-detail-table th {
        background: #e0e7ef;
        color: #0d6efd;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .order-detail-table tr:last-child td {
        border-bottom: none;
    }

    .order-detail-table tr:hover {
        background: #f1f5fb;
    }

    .price {
        color: #e63946;
        font-weight: bold;
    }
</style>

<div class="order-detail-container">
    <div class="order-detail-header">
        🧾 Chi tiết đơn hàng #<?php echo $order->order_code; ?>
    </div>
    <div class="order-detail-info">
        <p><strong>Ngày đặt:</strong> <?php echo date("d/m/Y H:i", strtotime($order->create_at)); ?></p>
        <p><strong>Tổng tiền:</strong> <span class="price"><?php echo number_format($order->total_price); ?>₫</span></p>
        <p><strong>Trạng thái:</strong> <?php echo ucfirst($order->status); ?></p>
    </div>
    <h3 style="margin-top:28px;color:#0d6efd;">Sản phẩm trong đơn</h3>
    <table class="order-detail-table">
        <tr>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá</th>
            <th>Thành tiền</th>
        </tr>
        <?php foreach ($orderDetails as $item): ?>
            <tr>
                <td><?php echo $item->name; ?></td>
                <td><?php echo $item->number; ?></td>
                <td class="price"><?php echo number_format($item->price); ?>₫</td>
                <td class="price"><?php echo number_format($item->price * $item->number); ?>₫</td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
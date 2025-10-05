<style>
    body {
        background: #f5f7fa;
    }

    .order-history-container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 24px;
        font-family: "Segoe UI", Tahoma, sans-serif;
        background: #f8fafc;
        border-radius: 18px;
        box-shadow: 0 6px 32px rgba(0, 0, 0, 0.08);
    }

    .order-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
        overflow: hidden;
        border: none;
    }

    .order-card-header {
        background: linear-gradient(90deg, #0d6efd 60%, #38bdf8 100%);
        color: #fff;
        font-size: 22px;
        font-weight: bold;
        padding: 18px;
        text-align: center;
        letter-spacing: 1px;
        border-bottom: 1px solid #e5e7eb;
    }

    .order-card-body {
        padding: 28px 24px;
    }

    .order-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.04);
    }

    .order-table thead {
        background: #e0e7ef;
    }

    .order-table th,
    .order-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
        font-size: 15px;
    }

    .order-table th {
        font-weight: 700;
        text-transform: uppercase;
        color: #0d6efd;
        background: #e0e7ef;
        letter-spacing: 0.5px;
    }

    .order-table tr:last-child td {
        border-bottom: none;
    }

    .order-table tr {
        transition: background 0.2s;
    }

    .order-table tr:hover {
        background: #f1f5fb;
    }

    .status {
        padding: 5px 14px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        display: inline-block;
        min-width: 110px;
        text-align: center;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
    }

    .status.success {
        background: #e6f4ea;
        color: #198754;
        border: 1px solid #b6e2c7;
    }

    .status.warning {
        background: #fff8e1;
        color: #f59e42;
        border: 1px solid #ffe0b2;
    }

    .status.danger {
        background: #fde2e1;
        color: #dc3545;
        border: 1px solid #f5c2c7;
    }

    .status.other {
        background: #e2e3e5;
        color: #41464b;
        border: 1px solid #cfd2d6;
    }

    .price {
        color: #e63946;
        font-weight: bold;
        font-size: 16px;
        letter-spacing: 0.5px;
    }

    .btn-view {
        display: inline-block;
        padding: 7px 18px;
        border-radius: 24px;
        border: none;
        color: #fff;
        background: linear-gradient(90deg, #0d6efd 60%, #38bdf8 100%);
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        box-shadow: 0 2px 8px rgba(13, 110, 253, 0.08);
        transition: background 0.2s, box-shadow 0.2s;
        vertical-align: middle;
        /* Thêm dòng này */
        margin-bottom: 6px;
    }

    .order-table td:last-child {
        white-space: nowrap;
        /* Giữ nút trên cùng 1 dòng */
    }

    .btn-view:hover {
        background: linear-gradient(90deg, #38bdf8 60%, #0d6efd 100%);
        box-shadow: 0 4px 16px rgba(13, 110, 253, 0.16);
        color: #fff;
    }
</style>


<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>

<div class="order-history-container">
    <div class="order-card">
        <div class="order-card-header">
            📦 Lịch sử đơn hàng
        </div>
        <div class="order-card-body">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Ngày tạo</th>
                        <th>Trạng thái</th>
                        <th>Phương thức thanh toán</th>
                        <th>Thanh toán</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>#<?php echo $o->id; ?></td>
                            <td><?php echo $o->customer_name; ?></td>
                            <td class="price"><?php echo number_format($o->total_price); ?>₫</td>
                            <td><?php echo date("d/m/Y H:i", strtotime($o->create_at)); ?></td>
                            <td>
                                <?php if ($o->status == 'completed'): ?>
                                    <span class="status success">✅ Hoàn tất</span>
                                <?php elseif ($o->status == 'pending'): ?>
                                    <span class="status warning">⏳ Đang xử lý</span>
                                <?php else: ?>
                                    <span class="status other">Khác</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo strtoupper($o->payment_method); ?></td>
                            <td>
                                <?php if ($o->payment_status == 'paid'): ?>
                                    <span class="status success">Đã thanh toán</span>
                                <?php else: ?>
                                    <span class="status danger">Chưa thanh toán</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="index.php?controller=orderhistory&action=detail&id=<?php echo $o->id; ?>" class="btn-view">
                                    Xem
                                </a>
                                <?php if ($o->status != 'completed'): ?>
                                    <a href="index.php?controller=orderhistory&action=cancel&id=<?php echo $o->id; ?>"
                                        class="btn-view" style="background:linear-gradient(90deg,#dc3545 60%,#ff7675 100%);margin-left:8px;">
                                        Hủy
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
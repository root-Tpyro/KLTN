<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng (Admin)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #F8E21C;
            --bg: #F9FAFB;
            --surface: #FFFFFF;
            --border: #E5E7EB;
            --text: #1E293B;
            --muted: #6B7280;
            --radius: 12px;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        body {
            font-family: "Quicksand", sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 40px;
        }

        /* HEADER */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 700;
            margin: 0;
        }

        .page-header small {
            color: var(--muted);
            display: block;
            font-size: 14px;
            margin-top: 4px;
        }

        .btn-back {
            background: #ef4444;
            color: #fff;
            padding: 10px 18px;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: #dc2626;
        }

        /* LAYOUT */
        .order-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        @media(max-width:900px) {
            .order-layout {
                grid-template-columns: 1fr;
            }
        }

        /* LEFT */
        .order-left,
        .order-right {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
        }

        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status.processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status.shipping {
            background: #dcfce7;
            color: #166534;
        }

        .status.completed {
            background: #bbf7d0;
            color: #14532d;
        }

        /* PRODUCT LIST */
        .product-list {
            border-top: 1px solid var(--border);
            margin-top: 10px;
        }

        .product-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }

        .product-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
            margin-right: 14px;
        }

        .product-info {
            flex: 1;
        }

        .product-info strong {
            display: block;
            font-weight: 600;
        }

        .product-info span {
            color: var(--muted);
            font-size: 14px;
        }

        .product-total {
            font-weight: 700;
        }

        /* TOTAL BOX */
        .total-box {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .total-grand {
            font-size: 18px;
            font-weight: 800;
        }

        /* RIGHT PANEL */
        .info-block {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .info-block strong {
            font-weight: 600;
        }

        .info-block span {
            color: var(--muted);
            font-size: 14px;
        }

        .badge-paid {
            background: #dcfce7;
            color: #166534;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-unpaid {
            background: #fee2e2;
            color: #991b1b;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="page-header">
        <div>
            <h1>Chi tiết đơn hàng</h1>
            <small>Sản phẩm #12345, 16/10/2025</small>

        </div>
        <a href="#" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>

    <div class="order-layout">
        <!-- LEFT -->
        <div class="order-left">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <div>
                    <h2 style="margin:0;font-size:18px;">#12345 – 16/10/2025</h2>
                </div>
                <span class="status processing">Đã xác nhận</span>
            </div>


            <div class="product-list">
                <div class="product-item">
                    <img src="https://via.placeholder.com/60" alt="">
                    <div class="product-info">
                        <strong>Áo thun trắng</strong>
                        <span>120.000₫ × 2</span>
                    </div>
                    <div class="product-total">240.000₫</div>
                </div>

                <div class="product-item">
                    <img src="https://via.placeholder.com/60" alt="">
                    <div class="product-info">
                        <strong>Quần jean xanh</strong>
                        <span>350.000₫ × 1</span>
                    </div>
                    <div class="product-total">350.000₫</div>
                </div>
            </div>

            <div class="total-box">
                <div class="total-line"><span>Tổng hàng</span><strong>590.000₫</strong></div>
                <div class="total-line"><span>Phí vận chuyển</span><strong>20.000₫</strong></div>
                <div class="total-line"><span>Giảm giá</span><strong>-30.000₫</strong></div>
                <div class="total-line total-grand"><span>Tổng cộng</span><strong>580.000₫</strong></div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="order-right">
            <h2 style="margin-top:0;font-size:18px;">Thông tin khách hàng</h2>
            <div class="info-block">
                <strong>Nguyễn Văn A</strong>
                <span>📞 0987 654 321</span>
                <span>✉️ a.nguyen@gmail.com</span>
                <span>🏠 123 Đường ABC, Quận 1, TP.HCM</span>
            </div>

            <hr style="margin:16px 0;border-color:#eee;">

            <div class="info-block">
                <strong>Phương thức thanh toán:</strong>
                <span>QR</span>

                <strong>Thanh toán:</strong>
                <span class="badge-paid">Đã thanh toán</span>
            </div>

            <hr style="margin:16px 0;border-color:#eee;">

            <div class="info-block">
                <strong>Ghi chú:</strong>
                <span>Giao hàng buổi sáng</span>
            </div>
        </div>
    </div>
</body>

</html>
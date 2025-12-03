<?php
// load LayoutTrangTrong.php
$this->layoutPath = "LayoutTTrong.php";
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Chi tiết đơn hàng</title>
    <style>
        :root {
            --primary: #f8c71c;
            /* vàng */
            --bg: #f6f8f7;
            --card: #ffffff;
            --muted: #6b6b6b;
            --success: #dff3ea;
            --accent: #f7b87a;
            --border: #e6e9e8;
            --green: #2fb673;
            --danger: #ff7a59;
            --text: #222;
            --radius: 12px;
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }


        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: 0 6px 18px rgba(20, 20, 20, 0.04);
            padding: 22px;
            border: 1px solid var(--border);
        }

        /* Header */
        .order-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px
        }

        .order-title h1 {
            font-size: 20px;
            margin: 0 0 6px 0
        }

        .order-meta {
            color: var(--muted);
            font-size: 13px
        }

        .status-badge {
            background: rgba(47, 182, 115, 0.08);
            color: var(--green);
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 600
        }

        /* progress */
        .progress-wrap {
            margin: 14px 0 22px
        }

        .progress-bar {
            height: 8px;
            background: var(--border);
            border-radius: 8px;
            position: relative
        }

        .progress-fill {
            height: 8px;
            background: linear-gradient(90deg, var(--primary), #f39c12);
            width: 72%;
            border-radius: 8px
        }

        .steps {
            display: flex;
            justify-content: space-between;
            margin-top: 12px
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            width: 20%;
        }

        .step .dot {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--card);
            border: 2px solid var(--primary)
        }

        .step.done .dot {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary)
        }

        .step .label {
            font-size: 12px;
            color: var(--muted);
            text-align: center
        }

        /* main content layout */
        .grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 20px;
            align-items: stretch;
        }

        .info-item {
            background: var(--card);
            border-radius: 10px;
            padding: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            min-height: 240px;
        }

        .info-item h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 14px;
            margin-top: 5px;
            color: var(--text)
        }

        .info-item p {
            margin: 10px 0;
            color: var(--muted);
            font-size: 15px
        }

        .info-item p strong {
            color: var(--text);
            font-weight: 700
        }

        .info-item p {
            margin: 8px 0;
            color: var(--muted)
        }

        /* outlined white icons with black stroke (no circular background) */
        .info-icon-outline {
            display: inline-block;
            font-size: 16px;
            line-height: 1;
            color: #fff;
            -webkit-text-stroke: 0.9px #000;
            -webkit-text-fill-color: #fff;
            text-shadow: 1px 1px 0 #000, -1px -1px 0 #000, 1px -1px 0 #000, -1px 1px 0 #000;
            background: transparent;
            border: none;
            margin-right: 8px;
        }

        /* order summary */
        .summary {
            background: var(--card);
            border-radius: 10px;
            padding: 18px;
            border: 1px solid var(--border)
        }

        .summary .row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            align-items: center
        }

        .summary .total {
            font-weight: 700;
            font-size: 20px;
            color: #d35400
        }

        .summary .discount {
            color: #16a34a
        }

        /* products */
        .products {
            margin-top: 12px
        }

        .product {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 12px;
            background: #fff;
            border-radius: 8px;
            border: 1px solid var(--border);
            margin-bottom: 10px
        }

        .product img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 6px
        }

        .product .title {
            font-weight: 600
        }

        .product .meta {
            color: var(--muted);
            font-size: 13px
        }

        .product .price {
            margin-left: auto;
            font-weight: 700
        }

        /* buttons */
        .actions {
            display: flex;
            gap: 12px
        }

        .btn {
            padding: 10px 14px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer
        }

        .summary {
            background: var(--card);
            border-radius: 10px;
            padding: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            min-height: 240px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .summary h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 14px;
            color: var(--text);
            margin-top: 5px;
        }

        .summary .row {
            display: flex;
            justify-content: space-between;
            margin: 7px 0;
            align-items: center;
            font-size: 15px;
        }

        .summary .total {
            font-weight: 800;
            font-size: 22px;
            color: #d35400;
        }

        /* small reference preview */
        .ref-img {
            max-width: 240px;
            opacity: 0.9;
            border-radius: 8px;
            margin-bottom: 10px
        }

        /* === NEW STATUS PROGRESS STYLE === */

        .order-tracking {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
        }

        .progress-bar {
            width: 100%;
            height: 10px;
            background: #e6e6e6;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .progress-bar .progress {
            height: 100%;
            background: #f4a029;
            border-radius: 20px;
        }

        .steps {
            display: flex;
            justify-content: space-between;
            text-align: center;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 16%;
            opacity: 0.4;
        }

        .step.active {
            opacity: 1;
        }

        .step .icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 2px solid #f4a029;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 8px;
            font-size: 18px;
            background: #fff8e9;
            color: #c57c16;
        }

        /* Action buttons */
        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            justify-content: flex-end;
        }

        .btn-confirm {
            padding: 5px 10px;
            background: #e8f5e9;
            color: #2fb673;
            border: 1px solid #2fb673;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-confirm:hover {
            background: #2fb673;
            color: #fff;
        }

        .btn-return {
            padding: 5px 10px;
            background: #ffe8d6;
            color: #f39c12;
            border: 1px solid #f39c12;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-return:hover {
            background: #f39c12;
            color: #fff;
        }

        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 4px;
            margin-right: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-confirm .btn-icon {
            background: #2fb673;
            color: #fff;
        }

        .btn-return .btn-icon {
            background: #f39c12;
            color: #fff;
        }

        /* Scrollable options container */
        .modal-options-scroll {
            max-height: 250px;
            overflow-y: scroll;
            padding-right: 8px;
            margin-bottom: 14px;
        }

        /* Scrollbar styling */
        .modal-options-scroll::-webkit-scrollbar {
            width: 8px;
        }

        .modal-options-scroll::-webkit-scrollbar-track {
            background: #f0f0f0;
            border-radius: 10px;
        }

        .modal-options-scroll::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .modal-options-scroll::-webkit-scrollbar-thumb:hover {
            background: #999;
        }

        /* Firefox scrollbar */
        .modal-options-scroll {
            scrollbar-color: #ccc #f0f0f0;
            scrollbar-width: thin;
        }

        /* Conditional form section */
        .modal-form-section {
            margin-top: 0;
            display: none;
        }

        .modal-form-section.visible {
            display: block;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #e0e0e0;
        }

        .modal-form-section label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #222;
            padding: 0;
            border: none;
        }

        .modal-form-section select,
        .modal-form-section textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d0d0d0;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            margin-bottom: 12px;
            box-sizing: border-box;
        }

        .modal-form-section select {
            background: #fff8e9;
            height: 40px;
        }

        .modal-form-section textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* Modal styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: #fff;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .modal-header {
            background: #f39c12;
            color: #fff;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 16px;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-body label {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 8px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .modal-body label:hover {
            background: #f5f5f5;
        }

        .modal-body label input[type="radio"]:checked {
            accent-color: #f39c12;
        }

        .modal-options-scroll label:has(input[type="radio"]:checked) {
            background: #fff8e9 !important;
            border-color: #f39c12;
        }

        .modal-options-scroll label:has(input[type="radio"]:checked) span {
            color: #222;
            font-weight: 600;
        }

        .modal-body input[type="radio"]:checked+span {
            font-weight: 600;
        }

        .modal-body input[type="radio"] {
            margin-right: 12px;
            cursor: pointer;
        }

        .modal-options-scroll label {
            margin-bottom: 0;
        }

        .modal-footer {
            padding: 16px 20px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-top: 1px solid #e0e0e0;
        }

        .modal-btn-cancel {
            padding: 10px 20px;
            background: #f0f0f0;
            color: #333;
            border: 1px solid #d0d0d0;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }

        .modal-btn-cancel:hover {
            background: #e0e0e0;
        }

        .modal-btn-submit {
            padding: 10px 20px;
            background: #f39c12;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }

        .modal-btn-submit:hover {
            background: #e8860a;
        }

        .modal-select {
            width: 100%;
            padding: 10px;
            border: 1px solid #d0d0d0;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            background: #fff8e9;
            color: #333;
            margin-bottom: 12px;
        }

        .modal-checkbox-wrapper {
            display: flex;
            align-items: flex-start;
            padding: 12px;
            border: 1px solid #d0d0d0;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .modal-checkbox-wrapper input[type="checkbox"] {
            margin-right: 10px;
            margin-top: 4px;
            cursor: pointer;
        }

        .modal-checkbox-wrapper label {
            cursor: pointer;
            flex: 1;
            margin: 0;
        }

        .modal-textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d0d0d0;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            resize: vertical;
            min-height: 80px;
            display: none;
        }

        .modal-textarea.visible {
            display: block;
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">

            <!-- HEADER ĐƠN HÀNG -->
            <div class="order-head">
                <div class="order-title">
                    <h1>Đơn hàng #<?= $order->id ?></h1>
                    <div class="order-meta">Ngày đặt: <strong><?= date("H:i d/m/Y", strtotime($order->create_at)) ?></strong></div>
                </div>

                <div style="display:flex;align-items:center;gap:12px">
                    <div class="status-badge"><?= ucfirst($order->status) ?></div>
                </div>
            </div>

            <!-- TRACKING TIẾN TRÌNH -->
            <!-- TRACKING TIẾN TRÌNH + ACTION -->
            <?php if ($order->return_status == null || $order->return_status == '' || $order->return_status == 'none'): ?>


                <!-- TRACKING GIAO HÀNG -->
                <div class="order-tracking">
                    <div class="progress-bar">
                        <?php
                        $percent = 0;
                        if ($order->status == "pending") $percent = 10;
                        if ($order->status == "processing") $percent = 30;
                        if ($order->status == "shipping") $percent = 70;
                        if ($order->status == "completed") $percent = 80;
                        if ($order->status == "received") $percent = 100;
                        ?>
                        <div class="progress" style="width: <?= $percent ?>%;"></div>
                    </div>

                    <div class="steps">
                        <div class="step <?= $order->status != 'pending' ? 'active' : '' ?>">
                            <div class="icon">○</div>
                            <span>Chưa Xác Nhận</span>
                        </div>

                        <div class="step <?= in_array($order->status, ['processing', 'shipping', 'completed']) ? 'active' : '' ?>">
                            <div class="icon">✔</div>
                            <span>Đã Xác Nhận</span>
                        </div>

                        <div class="step <?= in_array($order->status, ['shipping', 'completed']) ? 'active' : '' ?>">
                            <div class="icon">📦</div>
                            <span>Đang Chuẩn Bị</span>
                        </div>

                        <div class="step <?= in_array($order->status, ['completed']) ? 'active' : '' ?>">
                            <div class="icon">🚚</div>
                            <span>Đang Giao</span>
                        </div>

                        <div class="step <?= $order->status == 'completed' ? 'active' : '' ?>">
                            <div class="icon">📬</div>
                            <span>Đã Giao</span>
                        </div>

                        <div class="step <?= $order->status == 'received' ? 'active' : '' ?>">
                            <div class="icon">✅</div>
                            <span>Đã Nhận</span>
                        </div>
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="action-buttons">
                        <button class="btn-confirm" id="confirmBtn"><span class="btn-icon">✓</span>Xác nhận đã nhận hàng</button>
                        <button class="btn-return" id="returnBtn"><span class="btn-icon">↩</span>Yêu cầu hoàn hàng</button>
                    </div>
                </div>

            <?php else: ?>

                <!-- TRACKING HOÀN HÀNG -->
                <div class="return-tracking">
                    <div class="progress-bar">
                        <?php
                        $percent = 0;
                        if ($order->return_status == "p") $percent = 30;  // Pending
                        if ($order->return_status == "a") $percent = 70;  // Admin accepted
                        if ($order->return_status == "r") $percent = 100; // Refunded
                        ?>
                        <div class="progress" style="width: <?= $percent ?>%;"></div>
                    </div>

                    <div class="steps">
                        <div class="step active">
                            <span>Gửi yêu cầu</span>
                        </div>

                        <div class="step <?= in_array($order->return_status, ['a', 'r']) ? 'active' : '' ?>">
                            <span>Được chấp nhận</span>
                        </div>

                        <div class="step <?= $order->return_status == 'r' ? 'active' : '' ?>">
                            <span>Đã hoàn tiền</span>
                        </div>
                    </div>
                </div>

            <?php endif; ?>



            <div class="grid">
                <div class="info">

                    <!-- THÔNG TIN ĐƠN HÀNG -->
                    <div class="section info-item">
                        <h3>Thông tin đơn hàng</h3>
                        <div style="display:flex; gap:20px; flex-wrap:wrap">
                            <div style="min-width:240px">
                                <p><strong>Phương thức thanh toán</strong></p>
                                <p><?= $order->payment_method ?></p>

                                <p><strong>Trạng thái đơn hàng</strong></p>
                                <p><?= ucfirst($order->status) ?></p>
                            </div>

                            <div style="flex:1; min-width:200px">
                                <p><strong>Thông tin giao hàng</strong></p>

                                <p>
                                    <i class="info-icon-outline fa-solid fa-user"></i>
                                    <?= $order->customer_name ?>
                                </p>

                                <p class="muted">
                                    <i class="info-icon-outline fa-solid fa-phone"></i>
                                    <?= $order->customer_phone ?>
                                </p>

                                <p class="muted">
                                    <i class="info-icon-outline fa-solid fa-envelope"></i>
                                    <?= $order->customer_email ?>
                                </p>

                                <p class="muted">
                                    <i class="info-icon-outline fa-solid fa-map-pin"></i>
                                    <?= $order->customer_address ?>
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- DANH SÁCH SẢN PHẨM -->
                    <div class="section">
                        <h3>Sản phẩm đã đặt</h3>

                        <div class="products">
                            <?php foreach ($items as $item): ?>
                                <div class="product">
                                    <img src="assets/upload/products/<?= $item->photo ?>" alt="">
                                    <div>
                                        <div class="title"><?= $item->name ?></div>
                                        <div class="meta">X <?= $item->quantity ?></div>
                                    </div>
                                    <div class="price"><?= number_format($item->price) ?> ₫</div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- TỔNG TIỀN -->
                <div>
                    <div class="summary card">
                        <h3>Tổng tiền đơn hàng</h3>

                        <div class="row">
                            <div>Tạm tính:</div>
                            <div><?= number_format($totalBefore) ?> ₫</div>
                        </div>
                        <div class="row">
                            <div>Phí vận chuyển:</div>
                            <div>0 ₫</div>
                        </div>
                        <div class="row">
                            <div>Giảm giá:</div>
                            <div class="discount">-<?= number_format($discount) ?> ₫</div>
                        </div>

                        <hr>

                        <div class="row">
                            <div>Thành tiền:</div>
                            <div class="total"><?= number_format($totalAfter) ?> ₫</div>
                        </div>


                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.getElementById('printBtn').addEventListener('click', function() {
            window.print();
        });
        document.getElementById('contactBtn').addEventListener('click', function() {
            alert('Mở chat với shop...');
        });
    </script>


    <!-- RETURN REQUEST MODAL -->
    <div class="modal-overlay" id="returnModal">
        <div class="modal-box">
            <div class="modal-header">
                <span>Yêu cầu hoàn hàng</span>
                <button class="modal-close" id="modalClose">×</button>
            </div>
            <div class="modal-body">
                <p style="margin-bottom: 14px; font-weight: 600;">Lý do<span style="color: red;">*</span></p>
                <div class="modal-options-scroll">
                    <label>
                        <input type="radio" name="returnReason" value="Hàng lỗi, không hoạt động">
                        <span>Hàng lỗi, không hoạt động</span>
                    </label>
                    <label>
                        <input type="radio" name="returnReason" value="Hàng hết hạn sử dụng">
                        <span>Hàng hết hạn sử dụng</span>
                    </label>
                    <label>
                        <input type="radio" name="returnReason" value="Khác với mô tả">
                        <span>Khác với mô tả</span>
                    </label>
                    <label>
                        <input type="radio" name="returnReason" value="Hàng đã quá sử dụng">
                        <span>Hàng đã quá sử dụng</span>
                    </label>
                    <label>
                        <input type="radio" name="returnReason" value="Hàng giả, nhái">
                        <span>Hàng giả, nhái</span>
                    </label>
                    <label>
                        <input type="radio" name="returnReason" value="Không nhu cầu">
                        <span>Hàng nguyên vẹn nhưng không còn nhu cầu (sẽ trả nguyên seal, tem, hộp sản phẩm)</span>
                    </label>
                    <label>
                        <input type="radio" name="returnReason" value="Khác">
                        <span>Khác</span>
                    </label>
                </div>
                <div class="modal-form-section" id="otherReasonSection">
                    <label for="otherReasonText">Nhập lý do khác:</label>
                    <textarea id="otherReasonText" placeholder="Vui lòng nhập lý do của bạn..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn-cancel" id="modalCancel">Hủy</button>
                <button class="modal-btn-submit" id="modalSubmit">Gửi yêu cầu</button>
            </div>
        </div>
    </div>

    <script>
        // Return modal functionality
        const returnBtn = document.getElementById('returnBtn');
        const returnModal = document.getElementById('returnModal');
        const modalClose = document.getElementById('modalClose');
        const modalCancel = document.getElementById('modalCancel');
        const modalSubmit = document.getElementById('modalSubmit');
        const otherReasonSection = document.getElementById('otherReasonSection');
        const returnReasonRadios = document.querySelectorAll('input[name="returnReason"]');

        // Function to reset modal
        function resetModal() {
            document.querySelectorAll('input[name="returnReason"]').forEach(r => r.checked = false);
            otherReasonSection.classList.remove('visible');
            document.getElementById('otherReasonText').value = '';
        }

        // Show/hide textarea when "Khác" is selected
        returnReasonRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'Khác') {
                    otherReasonSection.classList.add('visible');
                } else {
                    otherReasonSection.classList.remove('visible');
                    document.getElementById('otherReasonText').value = '';
                }
            });
        });

        returnBtn.addEventListener('click', function() {
            returnModal.classList.add('active');
        });

        modalClose.addEventListener('click', function() {
            returnModal.classList.remove('active');
            resetModal();
        });

        modalCancel.addEventListener('click', function() {
            returnModal.classList.remove('active');
            resetModal();
        });
        modalSubmit.addEventListener('click', function() {
            const selectedReason = document.querySelector('input[name="returnReason"]:checked');
            if (!selectedReason) {
                alert('Vui lòng chọn lý do hoàn hàng');
                return;
            }

            let finalReason = selectedReason.value;
            if (selectedReason.value === 'Khác') {
                const otherText = document.getElementById('otherReasonText').value.trim();
                if (!otherText) {
                    alert('Vui lòng nhập lý do khác');
                    return;
                }
                finalReason = otherText;
            }

            // Gửi AJAX
            fetch("index.php?controller=orderdetail&action=returnRequest&id=<?= $order->id ?>", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "return_reason=" + encodeURIComponent(finalReason)
                })
                .then(res => res.text())
                .then(data => {
                    alert('Gửi yêu cầu hoàn hàng thành công!');
                    returnModal.classList.remove('active');
                    resetModal();
                    location.reload();

                })
                .catch(err => alert("Có lỗi xảy ra: " + err));
        });


        // Close modal when clicking outside
        returnModal.addEventListener('click', function(e) {
            if (e.target === returnModal) {
                returnModal.classList.remove('active');
                resetModal();
            }
        });

        document.getElementById('confirmBtn').addEventListener('click', function() {
            this.textContent = 'Đã xác nhận';
            this.classList.remove('success');
            this.style.background = '#e6f7ee';
            this.disabled = true;
            alert('Cảm ơn — đơn hàng đã được xác nhận đã nhận hàng.');
        });
        document.getElementById('printBtn').addEventListener('click', function() {
            window.print();
        });
        document.getElementById('contactBtn').addEventListener('click', function() {
            alert('Chức năng liên hệ người bán — mở chat hoặc gọi.');
        });
    </script>
</body>

</html>
<?php
$this->layoutPath = "Layout.php";

?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  /* === CHỈ CSS RIÊNG CHO TRANG NÀY === */
  .order-detail-page {
    font-family: inherit;
    color: #1e293b;
  }

  .order-detail-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
  }

  .order-detail-header h1 {
    font-size: 22px;
    font-weight: 700;
  }

  .order-detail-header .btn-back {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #ef4444;
    color: #fff;
    border-radius: 8px;
    padding: 8px 14px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.25s;
  }

  .order-detail-header .btn-back:hover {
    background: #dc2626;
  }

  .order-detail-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
  }

  @media (max-width: 900px) {
    .order-detail-layout {
      grid-template-columns: 1fr;
    }
  }


  /* ORDER META */
  .order-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 10px 16px;
    margin-bottom: 18px;
  }

  .order-meta strong {
    font-weight: 700;
  }

  .order-meta span {
    font-size: 14px;
    color: #6b7280;
  }

  /* STATUS BADGE */
  /* === Badge trạng thái hiện đại hơn === */
  .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 15px;
    padding: 6px 16px;
    border-radius: 999px;
    background: #e8fcef;
    color: #16a34a;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  }

  .status-badge i {
    font-size: 10px;
  }

  /* Icon sẽ theo màu của trạng thái */
  .status-pending i {
    color: #b45309 !important;
  }

  .status-processing i {
    color: #2563eb !important;
  }

  .status-shipping i {
    color: #15803d !important;
  }

  .status-completed i {
    color: #065f46 !important;
  }

  .status-cancelled i {
    color: #b91c1c !important;
  }


  /* Tùy theo trạng thái đổi màu */
  /* === Badge trạng thái chuẩn màu theo từng trạng thái === */
  .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 15px;
    padding: 6px 16px;
    border-radius: 999px;
    background: #e8fcef;
    color: #16a34a;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  }

  .status-badge i {
    font-size: 10px;
  }

  /* === Các trạng thái cụ thể (đè ưu tiên bằng !important) === */
  /* === 1. Chờ xác nhận – VÀNG === */
  .status-pending {
    background: #fff7e6 !important;
    color: #b45309 !important;
  }

  /* === 2. Đã xác nhận – XANH BIỂN === */
  .status-processing {
    background: #e0f2fe !important;
    color: #2563eb !important;
  }

  /* === 3. Đang đóng gói – TÍM === */
  .status-packing {
    background: #f3e5f5 !important;
    color: #6a1b9a !important;
  }

  /* === 4. Đang giao – XANH NGỌC === */
  .status-shipping {
    background: #dcfce7 !important;
    color: #15803d !important;
  }

  /* === 5. Đã giao – XANH LÁ ĐẬM === */
  .status-completed {
    background: #d1fae5 !important;
    color: #065f46 !important;
  }

  /* === 6. Đã hủy – ĐỎ NHẠT === */
  .status-cancelled {
    background: #fee2e2 !important;
    color: #b91c1c !important;
  }

  /* === 7. Yêu cầu hoàn hàng – ĐỎ === */
  .status-return_requested {
    background: #ffebee !important;
    color: #c62828 !important;
  }

  /* === 8. Đã hoàn hàng – NÂU ĐẤT === */
  .status-returned {
    background: #fbe9e7 !important;
    color: #b45309 !important;
    border: 1px solid #b45309 !important;
  }

  /* === Đơn hàng / Ngày đặt to và rõ hơn === */
  .order-meta strong {
    font-size: 17px;
    color: #1a1a1a;
  }

  .order-meta span {
    font-size: 15px;
    color: #4b5563;
  }

  /* === Khoảng cách giữa các dòng trong thông tin khách hàng === */
  .order-card .info-line {
    margin-bottom: 18px;
  }

  /* === Làm nổi bật phần thanh toán === */
  .order-card .info-line:nth-last-child(2) span {
    color: #2563eb;
    /* xanh dương cho phương thức thanh toán */
    font-weight: 600;
  }

  .order-card .info-line:last-child span {
    color: #eab308;
    /* vàng cho chưa thanh toán */
    font-weight: 600;
  }

  .order-card .info-line:last-child span:contains("✅ Đã thanh toán") {
    color: #16a34a !important;
    /* xanh lá cho đã thanh toán */
  }

  /* PRODUCT LIST */
  .product-item {
    display: flex;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #e5e7eb;
    gap: 14px;
  }

  .product-item:last-child {
    border-bottom: none;
  }

  .product-item img {
    width: 65px;
    height: 65px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid #eee;
  }

  .product-info {
    flex: 1;
  }

  .product-name {
    font-weight: 500;
    color: #1f2937;
    /* xám đậm, mềm hơn đen tuyệt đối */
  }

  .product-price {
    color: #6b7280;
    font-size: 14px;
  }

  .product-total {
    font-weight: 700;
    white-space: nowrap;
  }

  /* TOTAL BOX */
  .total-box {
    margin-top: 20px;
    border-top: 1px solid #e5e7eb;
    padding-top: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .total-line {
    display: flex;
    justify-content: space-between;
    font-size: 15px;
  }

  .total-grand {
    font-size: 17px;
    font-weight: 600;
    color: #dc2626;
    /* đỏ đặc trưng - bạn có thể đổi màu thương hiệu ở đây */
    letter-spacing: 0.3px;
  }

  .total-grand strong {
    font-weight: 600;
    color: #dc2626;
    /* đồng màu với chữ */
  }


  .order-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    padding: 20px 24px;
    margin-bottom: 20px;
    font-family: "Inter", sans-serif;
  }

  .order-card h2 {
    font-size: 20px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 16px;
  }

  .order-card .info-line {
    margin-bottom: 12px;
    line-height: 1.7;
    display: flex;
    flex-direction: column;
  }

  .order-card .info-line strong {
    color: #1a1a1a;
    font-weight: 600;
    margin-bottom: 3px;
  }

  .order-card .info-line span {
    color: #555;
    font-size: 15px;
  }

  /* Cách riêng cho phần thanh toán */
  .order-card .info-line:nth-last-child(2) span {
    color: #007bff;
    /* xanh dương cho COD hoặc phương thức khác */
    font-weight: 500;
  }

  .order-card .info-line:last-child span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    color: #eab308;
    /* vàng cho “Chưa thanh toán” */
  }

  /* Nếu trạng thái là “Đã thanh toán” thì màu xanh lá */
  .order-card .info-line:last-child span:has(> strong),
  .order-card .info-line:last-child span:contains("✅ Đã thanh toán") {
    color: #16a34a !important;
  }

  .payment-method {
    color: #1d4ed8;
    /* Xanh đậm hơn, dễ nhìn trên nền trắng */
    font-weight: 600;
  }

  .payment-status {
    font-weight: 600;
  }

  /* Trạng thái chưa thanh toán */
  .payment-status.pending {
    color: #7c3aed !important;
    /* Tím tươi – hiện đại, nổi bật */
    font-weight: 600;
  }

  /* Trạng thái đã thanh toán */
  .payment-status.paid {
    color: #16a34a !important;
    /* Xanh lá tươi → cảm giác hoàn tất, tích cực */
  }

  /* RETURN REQUEST BOX (admin) */
  .return-request {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff7ed;
    border: 1px solid #f3c88a;
    padding: 12px 14px;
    border-radius: 8px;
    margin-top: 12px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
  }

  .return-request .return-left {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #92400e;
  }

  .return-request .return-left .return-text {
    font-weight: 600;
    color: #111827;
  }

  .return-request .return-actions button {
    padding: 8px 12px;
    border-radius: 6px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    margin-left: 8px;
  }

  .return-request .btn-approve {
    background: #16a34a;
    color: #fff;
  }

  .return-request .btn-reject {
    background: #ef4444;
    color: #fff;
  }

  /* Full-width return request that spans both columns */
  .return-request-full {
    margin-top: 18px;
    padding: 14px 18px;
    border-radius: 8px;
    width: 100%;
    box-sizing: border-box;
  }
</style>

<div class="order-detail-page">
  <div class="order-detail-header">
    <h1>Chi tiết đơn hàng</h1>
    <a href="index.php?controller=orders" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
  </div>

  <div class="order-detail-layout">
    <!-- LEFT SIDE -->
    <div class="order-card">
      <?php
      $statusClass = match ($order->status) {
        'pending'           => 'status-pending',
        'processing'        => 'status-processing',
        'packing'           => 'status-packing',
        'shipping'          => 'status-shipping',
        'completed'         => 'status-completed',
        'canceled',
        'cancelled'         => 'status-canceled',
        'return_requested'  => 'status-return-requested',
        'returned'          => 'status-returned',
        default             => 'status-pending'
      };

      $statusText = match ($order->status) {
        'pending'           => 'Chờ xác nhận',
        'processing'        => 'Đã xác nhận',
        'packing'           => 'Đang đóng gói',
        'shipping'          => 'Đang giao',
        'completed'         => 'Đã giao',
        'canceled',
        'cancelled'         => 'Đã hủy',
        'return_requested'  => 'Yêu cầu hoàn hàng',
        'returned'          => 'Hoàn hàng',
        default             => 'Chờ xác nhận'
      };
      ?>


      <div class="order-meta">
        <div>
          <strong>Đơn hàng #<?php echo $order->id; ?></strong><br>
          <span>Ngày đặt: <?php echo $order->create_at; ?></span>
        </div>
        <span class="status-badge <?php echo $statusClass; ?>">
          <i class="fa-solid fa-circle"></i> <?php echo $statusText; ?>
        </span>
      </div>

      <?php foreach ($data as $rows):
        $product = $this->modelGetProducts($rows->product_id);
      ?>
        <div class="product-item">
          <img src="../assets/upload/products/<?php echo htmlspecialchars($product->photo); ?>" alt="">
          <div class="product-info">
            <div class="product-name"><?php echo htmlspecialchars($product->name); ?></div>
            <div class="product-price"> × <?php echo $rows->number; ?></div>
          </div>
          <div class="product-total"><?php echo number_format($rows->price * $rows->number); ?>₫</div>
        </div>
      <?php endforeach; ?>

      <?php
      $discount = 0;
      if (!empty($order->discount_percent)) {
        $discount = ($total * $order->discount_percent) / 100;
      }
      ?>

      <div class="total-box">
        <div class="total-line"><span>Tổng giá hàng</span><strong><?php echo number_format($total); ?>₫</strong></div>
        <div class="total-line"><span>Phí vận chuyển</span><strong>0₫</strong></div>
        <div class="total-line"><span>Giảm giá (<?php echo $order->discount_percent ?? 0; ?>%)</span><strong>-<?php echo number_format($discount); ?>₫</strong></div>
        <div class="total-line total-grand"><span>Tổng cộng</span><strong><?php echo number_format($total - $discount); ?>₫</strong></div>
      </div>
    </div>

    <script>
      // Generalized handlers for any return-request box on the page
      document.addEventListener('DOMContentLoaded', function() {

        async function updateReturn(action, btn) {
          btn.disabled = true;

          const url = `index.php?controller=orders&action=${action}&id=<?= $order->id ?>`;

          const res = await fetch(url);
          const data = await res.json();

          if (data.success) {
            const label = document.querySelector('.return-request-full .return-text');

            if (action === 'approveReturn') {
              btn.textContent = "Đã duyệt";
              label.textContent = "Đã duyệt";
            } else {
              btn.textContent = "Đã từ chối";
              label.textContent = "Đã từ chối";
            }

            document.querySelector('.btn-approve')?.setAttribute('disabled', true);
            document.querySelector('.btn-reject')?.setAttribute('disabled', true);
          }
        }

        document.querySelector('.btn-approve')?.addEventListener('click', function() {
          updateReturn('approveReturn', this);
        });

        document.querySelector('.btn-reject')?.addEventListener('click', function() {
          updateReturn('rejectReturn', this);
        });
      });
    </script>

    <!-- RIGHT SIDE -->
    <div class="order-card">
      <h2>Thông tin khách hàng</h2>

      <div class="info-line">
        <strong><?php echo htmlspecialchars($customer->name); ?></strong>
        <span>Số điện thoại: <?php echo htmlspecialchars($customer->phone); ?></span>
        <span>Email: <?php echo htmlspecialchars($customer->email ?? 'Không có'); ?></span>
        <span>Địa chỉ: <?php echo htmlspecialchars($customer->address); ?></span>
      </div>
      <div class="info-line">
        <strong>Phương thức thanh toán:</strong>
        <span class="payment-method">
          <?php echo htmlspecialchars($order->payment_method ?? 'COD'); ?>
        </span>
      </div>

      <div class="info-line">
        <strong>Trạng thái thanh toán:</strong>
        <span class="payment-status <?php echo $order->payment_status == 'paid' ? 'paid' : 'pending'; ?>">
          <?php echo $order->payment_status == 'paid' ? '✅ Đã thanh toán' : 'Chưa thanh toán'; ?>
        </span>
      </div>


    </div>
  </div>

  <?php
  // Hiển thị khung dài dưới 2 cột nếu có yêu cầu hoàn hàng
  $returnReason = $order->return_reason ?? $order->return_request ?? '';
  if (!empty($returnReason)) :
  ?>
    <div class="return-request return-request-full" id="returnRequestBoxFull">
      <div class="return-left">
        <i class="fa-solid fa-truck-arrow-right" style="color:#92400e"></i>
        <div><strong>Yêu cầu hoàn hàng:</strong> <span class="return-text"><?= htmlspecialchars($returnReason) ?></span></div>
      </div>
      <div class="return-actions">
        <button class="btn-approve">Duyệt</button>
        <button class="btn-reject">Từ chối</button>
      </div>
    </div>
  <?php endif; ?>

</div>
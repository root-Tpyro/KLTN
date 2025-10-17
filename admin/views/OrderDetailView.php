<?php
$this->layoutPath = "Layout.php";
$order = $this->modelGetOrders($id);
$customer = $this->modelGetCustomers($order->customer_id);
$total = $this->modelTotalOrder($id);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  :root {
    --primary: #F8E21C;
    --primary-hover: #e0cb12;
    --bg: #F9FAFB;
    --surface: #FFFFFF;
    --border: #E5E7EB;
    --text: #1E293B;
    --muted: #6B7280;
    --radius: 12px;
    --shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    --transition: all 0.25s ease;
  }

  body {
    font-family: "Quicksand", sans-serif;
    background: var(--bg);
    color: var(--text);
  }

  /* HEADER */
  .order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
  }

  .order-header h1 {
    font-size: 24px;
    font-weight: 700;
    color: var(--text);
  }

  .order-header small {
    color: var(--muted);
    font-weight: 500;
  }

  .btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ef4444;
    color: #fff;
    padding: 10px 18px;
    border-radius: var(--radius);
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
  }

  .btn-back:hover {
    background: #dc2626;
    transform: translateY(-1px);
  }

  /* MAIN LAYOUT */
  .order-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
  }

  @media (max-width: 900px) {
    .order-layout {
      grid-template-columns: 1fr;
    }
  }

  /* LEFT PANEL */
  .order-left {
    background: var(--surface);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    padding: 20px;
  }

  .order-left h2 {
    font-weight: 700;
    margin-bottom: 15px;
  }

  /* STATUS BADGE */
  .status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 14px;
  }

  .status-pending {
    background: #fef3c7;
    color: #92400e;
  }

  .status-processing {
    background: #dbeafe;
    color: #1e40af;
  }

  .status-shipping {
    background: #dcfce7;
    color: #166534;
  }

  .status-completed {
    background: #bbf7d0;
    color: #14532d;
  }

  .status-cancelled {
    background: #fee2e2;
    color: #991b1b;
  }

  /* PRODUCT LIST */
  .product-item {
    display: flex;
    align-items: center;
    border-bottom: 1px solid var(--border);
    padding: 12px 0;
    gap: 15px;
  }

  .product-item:last-child {
    border-bottom: none;
  }

  .product-item img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #eee;
  }

  .product-info {
    flex: 1;
  }

  .product-name {
    font-weight: 600;
    color: var(--text);
  }

  .product-price {
    color: var(--muted);
    font-size: 14px;
  }

  .product-total {
    font-weight: 700;
  }

  /* TOTAL SECTION */
  .total-box {
    margin-top: 20px;
    border-top: 1px solid var(--border);
    padding-top: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .total-line {
    display: flex;
    justify-content: space-between;
  }

  .total-line strong {
    font-weight: 700;
  }

  .total-grand {
    font-size: 18px;
    color: var(--text);
    font-weight: 800;
  }

  /* RIGHT PANEL */
  .order-right {
    background: var(--surface);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    padding: 20px;
  }

  .order-right h2 {
    font-weight: 700;
    margin-bottom: 15px;
  }

  .info-block {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .info-block strong {
    color: var(--text);
    font-weight: 600;
  }

  .info-block span {
    color: var(--muted);
    font-size: 14px;
  }
</style>

<div class="order-header">
  <div>
    <h1>Đơn hàng #<?php echo $order->id; ?></h1>
    <small>Ngày đặt: <?php echo $order->create_at; ?></small>
  </div>
  <a href="index.php?controller=orders" class="btn-back">
    <i class="fa-solid fa-arrow-left"></i> Quay lại
  </a>
</div>

<div class="order-layout">
  <!-- LEFT SIDE -->
  <div class="order-left">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
      <h2>Chi tiết đơn hàng</h2>
      <?php
      $statusClass = match ($order->status) {
        'pending' => 'status-pending',
        'processing' => 'status-processing',
        'shipping' => 'status-shipping',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled',
        default => 'status-pending'
      };
      $statusText = match ($order->status) {
        'pending' => 'Chờ xác nhận',
        'processing' => 'Đã xác nhận',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn tất',
        'cancelled' => 'Đã hủy',
        default => 'Chờ xác nhận'
      };
      ?>
      <span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
    </div>

    <?php foreach ($data as $rows):
      $product = $this->modelGetProducts($rows->product_id);
    ?>
      <div class="product-item">
        <img src="../assets/upload/products/<?php echo htmlspecialchars($product->photo); ?>" alt="">
        <div class="product-info">
          <div class="product-name"><?php echo htmlspecialchars($product->name); ?></div>
          <div class="product-price">
            <?php echo number_format($rows->price); ?>₫ × <?php echo $rows->number; ?>
          </div>
        </div>
        <div class="product-total">
          <?php echo number_format($rows->price * $rows->number); ?>₫
        </div>
      </div>
    <?php endforeach; ?>

    <div class="total-box">
      <div class="total-line"><span>Tổng giá hàng</span><strong><?php echo number_format($total); ?>₫</strong></div>
      <div class="total-line"><span>Phí vận chuyển</span><strong>20,000₫</strong></div>
      <div class="total-line"><span>Giảm giá</span><strong>-<?php echo number_format($order->discount ?? 0); ?>₫</strong></div>
      <div class="total-line total-grand">
        <span>Tổng cộng</span>
        <strong><?php echo number_format($total + 20000 - ($order->discount ?? 0)); ?>₫</strong>
      </div>
    </div>
  </div>

  <!-- RIGHT SIDE -->
  <div class="order-right">
    <h2>Thông tin khách hàng</h2>
    <div class="info-block">
      <strong><?php echo htmlspecialchars($customer->name); ?></strong>
      <span>Số điện thoại: <?php echo htmlspecialchars($customer->phone); ?></span>
      <span>Email: <?php echo htmlspecialchars($customer->email ?? 'Không có'); ?></span>
      <span>Địa chỉ: <?php echo htmlspecialchars($customer->address); ?></span>
    </div>

    <div style="margin-top:20px;">
      <strong>Phương thức thanh toán:</strong><br>
      <span><?php echo htmlspecialchars($order->payment_method ?? 'COD'); ?></span>
    </div>

    <div style="margin-top:20px;">
      <strong>Trạng thái thanh toán:</strong><br>
      <span><?php echo $order->payment_status == 'paid' ? '✅ Đã thanh toán' : '💸 Chưa thanh toán'; ?></span>
    </div>
  </div>
</div>
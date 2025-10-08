<?php  
  $this->layoutPath = "Layout.php"; 
  $order = $this->modelGetOrders($id);
  $customer = $this->modelGetCustomers($order->customer_id);
  $this->modelTotalOrder($id)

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
  --shadow: 0 4px 12px rgba(0,0,0,0.05);
  --transition: all 0.25s ease;
}

body {
  font-family: "Quicksand", sans-serif;
  background: var(--bg);
  color: var(--text);
}

/* Header */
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

/* Layout */
.order-layout {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 24px;
}

/* Left panel */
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
.status-delivered {
  background: #d1fae5;
  color: #065f46;
}

/* Product list */
.product-item {
  display: flex;
  align-items: center;
  border-bottom: 1px solid var(--border);
  padding: 12px 0;
  gap: 15px;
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

/* Notes + totals */
.note-box {
  margin-top: 15px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.note-box textarea {
  resize: none;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  padding: 10px;
  min-height: 60px;
  font-family: inherit;
}
.total-box {
  margin-top: 15px;
  padding-top: 12px;
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.total-line {
  display: flex;
  justify-content: space-between;
}
.total-line strong {
  font-weight: 700;
}

/* Right panel */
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
.customer-block {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.customer-block span {
  color: var(--muted);
  font-size: 14px;
}
.customer-block strong {
  font-weight: 600;
  color: var(--text);
}
.edit-link {
  font-size: 13px;
  color: var(--primary-hover);
  font-weight: 600;
  cursor: pointer;
}
</style>

<div class="order-header">
  <div>
    <h1>#<?php echo $order->id; ?></h1>
    <small><?php echo $order->create_at; ?></small>
  </div>
  <a href="javascript:history.back()" class="btn-back">
    <i class="fa-solid fa-arrow-left"></i> Quay lại
  </a>
</div>

<div class="order-layout">
  <!-- Left: Order Detail -->
  <div class="order-left">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
      <h2>Chi tiết đơn hàng</h2>
      <?php if($order->status == 0): ?>
        <span class="status-badge status-pending">Chưa giao</span>
      <?php else: ?>
        <span class="status-badge status-delivered">Đã giao</span>
      <?php endif; ?>
    </div>

    <?php foreach ($data as $rows): 
      $product = $this->modelGetProducts($rows->product_id);
    ?>
      <div class="product-item">
        <img src="../assets/upload/products/<?php echo htmlspecialchars($product->photo); ?>" alt="">
        <div class="product-info">
          <div class="product-name"><?php echo htmlspecialchars($product->name); ?></div>
          <div class="product-price"><?php echo number_format($rows->price); ?>₫ × <?php echo $rows->number; ?></div>
        </div>
        <div class="product-total"><?php echo number_format($rows->price * $rows->number); ?>₫</div>
      </div>
    <?php endforeach; ?>

    <div class="total-box">
      <div class="total-line"><span>Giá hàng</span><strong><?php echo number_format($this->modelTotalOrder($id)); ?>₫</strong></div>
      <div class="total-line"><span>Phí vận chuyển</span><strong>20,000₫</strong></div>
      <div class="total-line"><span>Tổng cộng</span><strong style="font-size:18px;"><?php echo number_format($this->modelTotalOrder($id)+20000); ?>₫</strong></div>
    </div>
  </div>

  <!-- Right: Customer Info -->
  <div class="order-right">
    <h2>Khách hàng</h2>
    <div class="customer-block">
      <strong><?php echo htmlspecialchars($customer->name); ?></strong>
      <span>1 đơn hàng</span>

      <div style="margin-top:15px;">
        <strong>Liên hệ</strong><br>
        <span><?php echo htmlspecialchars($customer->phone); ?></span><br>
        <span><?php echo htmlspecialchars($customer->email ?? 'Không có'); ?></span>
      </div>

      <div style="margin-top:15px;">
        <strong>Địa chỉ giao hàng</strong><br>
        <span><?php echo htmlspecialchars($customer->address); ?></span><br>
      </div>
    </div>
  </div>
</div>

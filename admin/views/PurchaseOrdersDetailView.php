<?php  
$this->layoutPath = "Layout.php";
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
  --primary: #F8E21C;
  --primary-hover: #e0cb12;
  --danger: #ef4444;
  --border: #E5E7EB;
  --radius: 10px;
  --transition: all 0.25s ease;
  --bg: #F9FAFB;
}
body { font-family: "Quicksand", sans-serif; background: var(--bg); }

.panel {
  background:#fff; border:1px solid var(--border);
  border-radius:var(--radius); box-shadow:0 4px 10px rgba(0,0,0,0.05);
  margin-top:20px; padding-bottom: 20px;
}
.panel-heading {
  background:var(--primary); padding:14px 20px;
  font-weight:700; color:#111; font-size:18px;
  border-radius: var(--radius) var(--radius) 0 0;
  display:flex; align-items:center; justify-content:space-between;
}
.panel-body { padding:24px; }

.detail-row {
  display:flex; margin-bottom:14px;
  border-bottom:1px dashed var(--border);
  padding-bottom:10px;
}
.detail-label { flex:0 0 200px; font-weight:600; color:#374151; }
.detail-value { flex:1; color:#111; }

.table {
  width:100%; border-collapse: collapse; margin-top:15px;
}
.table th, .table td {
  border:1px solid var(--border);
  padding:10px; text-align:center; vertical-align:middle;
}
.table th {
  background:var(--primary); color:#111; font-weight:700;
}
.table tr:hover { background:#FFFDE7; }

.total-section {
  text-align:right; font-weight:700; font-size:18px; margin-top:20px;
}

.btn-back {
  display:inline-flex; align-items:center; gap:8px;
  background:var(--danger); color:#fff; border:none;
  padding:10px 18px; border-radius:var(--radius);
  font-weight:600; text-decoration:none;
  transition:var(--transition);
}
.btn-back:hover { background:#dc2626; transform:translateY(-1px); }

.status-paid { color:#16A34A; font-weight:700; }
.status-unpaid { color:#DC2626; font-weight:700; }
</style>

<div class="col-md-12">
  <div class="panel">
    <div class="panel-heading">
      <span><i class="fa fa-file-invoice"></i> Chi tiết Phiếu Nhập #<?php echo $record->id; ?></span>
      <a href="index.php?controller=purchaseorders" class="btn-back"><i class="fa fa-arrow-left"></i> Quay lại</a>
    </div>

    <div class="panel-body">
      <!-- Thông tin chung -->
      <h4><i class="fa fa-info-circle"></i> Thông tin phiếu nhập</h4>
      <div class="detail-row">
        <div class="detail-label">Nhà cung cấp:</div>
        <div class="detail-value"><?php echo htmlspecialchars($this->getSupplierName($record->supplier_id)); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Ngày nhập:</div>
        <div class="detail-value"><?php echo date("d/m/Y", strtotime($record->import_date)); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Trạng thái thanh toán:</div>
        <div class="detail-value">
          <?php if ($record->payment_status === 'Đã thanh toán'): ?>
            <span class="status-paid"><i class="fa fa-check-circle"></i> Đã thanh toán</span>
          <?php else: ?>
            <span class="status-unpaid"><i class="fa fa-times-circle"></i> Chưa thanh toán</span>
          <?php endif; ?>
        </div>
      </div>
      <?php if (!empty($record->notes)): ?>
      <div class="detail-row">
        <div class="detail-label">Ghi chú:</div>
        <div class="detail-value"><?php echo nl2br(htmlspecialchars($record->notes)); ?></div>
      </div>
      <?php endif; ?>

      <!-- Danh sách sản phẩm -->
      <h4 style="margin-top:25px;"><i class="fa fa-boxes"></i> Danh sách sản phẩm</h4>
      <table class="table">
        <thead>
          <tr>
            <th>STT</th>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá nhập</th>
            <th>Thành tiền</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($details)): ?>
            <?php 
              $i = 1;
              $grandTotal = 0;
              foreach ($details as $item):
                $subtotal = $item->quantity * $item->unit_price;
                $grandTotal += $subtotal;
            ?>
              <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($item->name); ?></td>
                <td><?php echo number_format($item->quantity); ?></td>
                <td><?php echo number_format($item->unit_price, 0, ',', '.'); ?> ₫</td>
                <td><?php echo number_format($subtotal, 0, ',', '.'); ?> ₫</td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="5" style="color:#6B7280;">Không có sản phẩm nào trong phiếu này.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>

      <div class="total-section">
        Tổng cộng: <?php echo number_format($record->total_amount ?? ($grandTotal ?? 0), 0, ',', '.'); ?> ₫
      </div>
    </div>
  </div>
</div>

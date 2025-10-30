<?php  
$this->layoutPath = "Layout.php";
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
  --primary: #F8E21C; --primary-hover: #e0cb12;
  --danger: #ef4444; --danger-hover: #dc2626;
  --border: #E5E7EB; --radius: 10px; --transition: all 0.25s ease;
}
body { font-family: "Quicksand", sans-serif; }
.panel {
  background:#fff; border:1px solid var(--border);
  border-radius:var(--radius); box-shadow:0 4px 10px rgba(0,0,0,0.05);
  margin-top:20px;
}
.panel-heading { background:var(--primary); padding:14px 20px; font-weight:700; color:#111; }
.panel-body { padding:24px; }
.row { display:flex; margin-bottom:18px; align-items:center; }
.col-md-2 { flex:0 0 160px; font-weight:600; }
.col-md-10 { flex:1; }
.form-control, select, input, textarea {
  width:100%; padding:10px; border:1px solid var(--border);
  border-radius:var(--radius); transition:var(--transition);
}
.form-control:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(248,226,28,0.3); outline:none; }
.btn-primary, .btn-back {
  display:inline-flex; align-items:center; justify-content:center;
  padding:10px 18px; border-radius:var(--radius); font-weight:600;
  cursor:pointer; text-decoration:none; transition:var(--transition);
}
.btn-primary { background:var(--primary); color:#111; border:none; }
.btn-primary:hover { background:var(--primary-hover); transform:translateY(-1px); }
.btn-back { background:var(--danger); color:#fff; }
.btn-back:hover { background:var(--danger-hover); transform:translateY(-1px); }
</style>

<div class="col-md-12">
  <div class="panel">
    <div class="panel-heading"><i class="fa fa-clipboard-list"></i> 
      <?php echo isset($record) ? 'Cập nhật Phiếu Nhập' : 'Thêm Phiếu Nhập'; ?>
    </div>

    <div class="panel-body">
      <form method="post" action="<?php echo $action; ?>">

        <!-- Nhà cung cấp -->
        <div class="row">
          <div class="col-md-2">Nhà cung cấp</div>
          <div class="col-md-10">
            <select name="supplier_id" class="form-control" required style="max-width:300px;">
              <option value="">-- Chọn nhà cung cấp --</option>
              <?php foreach($suppliers as $s): ?>
                <option value="<?php echo $s->id; ?>" 
                  <?php echo isset($record) && $record->supplier_id == $s->id ? 'selected' : ''; ?>>
                  <?php echo $s->supplier_name; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- Sản phẩm -->
        <div class="row">
          <div class="col-md-2">Sản phẩm</div>
          <div class="col-md-10">
            <select name="product_id" id="productSelect" class="form-control" required style="max-width:400px;">
              <option value="">-- Chọn sản phẩm --</option>
              <?php foreach($products as $p): ?>
                <option value="<?php echo $p->id; ?>" 
                  <?php echo isset($record) && $record->product_id == $p->id ? 'selected' : ''; ?>>
                  <?php echo $p->name; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- Số lượng -->
        <div class="row">
          <div class="col-md-2">Số lượng</div>
          <div class="col-md-10">
            <input type="number" name="quantity" id="quantity" class="form-control"
              min="1" required style="max-width:200px;"
              value="<?php echo isset($record)?$record->quantity:1; ?>" onchange="updateTotal()">
          </div>
        </div>

        <!-- Giá nhập -->
        <div class="row">
          <div class="col-md-2">Giá nhập</div>
          <div class="col-md-10">
            <input type="number" name="unit_price" id="unit_price" class="form-control"
              step="0.01" min="0" required style="max-width:200px;"
              value="<?php echo isset($record)?$record->unit_price:0; ?>" onchange="updateTotal()">
          </div>
        </div>

        <!-- Thành tiền -->
        <div class="row">
          <div class="col-md-2">Thành tiền</div>
          <div class="col-md-10">
            <input type="text" id="total_price_display" class="form-control" readonly 
              style="max-width:250px; font-weight:700;"
              value="<?php echo isset($record)?number_format($record->total_price):'0'; ?>">
            <input type="hidden" name="total_price" id="total_price" 
              value="<?php echo isset($record)?$record->total_price:0; ?>">
          </div>
        </div>

        <!-- Ngày nhập -->
        <div class="row">
          <div class="col-md-2">Ngày nhập</div>
          <div class="col-md-10">
            <input type="date" name="import_date" class="form-control" style="max-width:200px;"
              value="<?php echo isset($record)?date('Y-m-d',strtotime($record->import_date)):date('Y-m-d'); ?>">
          </div>
        </div>

        <!-- Ghi chú -->
        <div class="row">
          <div class="col-md-2">Ghi chú</div>
          <div class="col-md-10">
            <textarea name="notes" class="form-control" rows="3"><?php echo isset($record)?htmlspecialchars($record->notes):''; ?></textarea>
          </div>
        </div>

        <!-- Thanh toán -->
        <div class="row">
          <div class="col-md-2">Trạng thái thanh toán</div>
          <div class="col-md-10">
            <select name="payment_status" class="form-control" style="max-width:250px;">
              <option value="Chưa thanh toán" <?php echo isset($record)&&$record->payment_status=='Chưa thanh toán'?'selected':''; ?>>Chưa thanh toán</option>
              <option value="Đã thanh toán" <?php echo isset($record)&&$record->payment_status=='Đã thanh toán'?'selected':''; ?>>Đã thanh toán</option>
            </select>
          </div>
        </div>

        <!-- Nút -->
        <div class="row" style="margin-top:25px;">
          <div class="col-md-2"></div>
          <div class="col-md-10" style="display:flex; gap:10px;">
            <a href="javascript:history.back()" class="btn-back"><i class="fa fa-arrow-left"></i> Quay lại</a>
            <button type="submit" class="btn-primary"><i class="fa fa-save"></i> Lưu phiếu nhập</button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>

<script>
function updateTotal(){
  const qty = parseFloat(document.getElementById("quantity").value) || 0;
  const price = parseFloat(document.getElementById("unit_price").value) || 0;
  const total = qty * price;
  document.getElementById("total_price_display").value = total.toLocaleString("vi-VN");
  document.getElementById("total_price").value = total;
}
updateTotal();
</script>

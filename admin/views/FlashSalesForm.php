<?php  
  // Load layout
  $this->layoutPath = "Layout.php";

  $isUpdate = isset($record) && $record != null;
?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- CKEditor -->
<script src="/KLTN/assets/ckeditor/ckeditor.js"></script>

<style>
:root {
  --primary: #F8E21C;
  --primary-hover: #e0cb12;
  --danger: #ef4444;
  --danger-hover: #dc2626;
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

/* Panel */
.panel {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow: hidden;
  transition: var(--transition);
  margin-top: 20px;
}

.panel:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

/* Header */
.panel-heading {
  background: var(--primary);
  color: #111;
  font-weight: 700;
  padding: 14px 20px;
  font-size: 18px;
  border-bottom: 1px solid var(--border);
  letter-spacing: 0.3px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.panel-heading i {
  font-size: 18px;
}

/* Body */
.panel-body {
  padding: 24px;
}

/* Form controls */
.form-control, select, input[type="text"], input[type="number"], input[type="file"], textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  background: var(--surface);
  color: var(--text);
  transition: var(--transition);
  font-size: 15px;
}

.form-control:focus, select:focus, input:focus, textarea:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(248,226,28,0.3);
  transform: scale(1.01);
}

/* Label column */
.row .col-md-2 {
  font-weight: 600;
  color: var(--text);
  display: flex;
  align-items: center;
}

/* Checkbox */
input[type="checkbox"] {
  accent-color: var(--primary);
  transform: scale(1.2);
  cursor: pointer;
  margin-right: 6px;
}

/* Buttons */
.btn-primary, .btn-back {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px 20px;
  border-radius: var(--radius);
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: var(--transition);
  height: 42px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.btn-primary {
  background: var(--primary);
  color: #111;
  border: none;
}

.btn-primary:hover {
  background: var(--primary-hover);
  transform: translateY(-1px);
}

.btn-back {
  background: var(--danger);
  color: #fff;
}

.btn-back:hover {
  background: var(--danger-hover);
  transform: translateY(-1px);
}

/* Spacing */
.row {
  margin-bottom: 18px;
}

/* Responsive */
@media (max-width: 768px) {
  .row {
    flex-direction: column;
  }
  .col-md-2, .col-md-10 {
    width: 100%;
  }


  
body { font-family: "Quicksand", sans-serif; background: var(--bg); color: var(--text); }

.panel { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; transition: var(--transition); margin-top: 20px; }
.panel:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.08); }
.panel-heading { background: var(--primary); color: #111; font-weight: 700; padding: 14px 20px; font-size: 18px; border-bottom: 1px solid var(--border); letter-spacing: 0.3px; display: flex; align-items: center; gap: 10px; }
.panel-heading i { font-size: 18px; }
.panel-body { padding: 24px; }
.form-control, select, input[type="text"], input[type="number"], input[type="date"], input[type="file"], textarea { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: var(--radius); background: var(--surface); color: var(--text); transition: var(--transition); font-size: 15px; }
.form-control:focus, select:focus, input:focus, textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(248,226,28,0.3); transform: scale(1.01); }
.row .col-md-2 { font-weight: 600; color: var(--text); display: flex; align-items: center; }
.btn-primary, .btn-back { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 20px; border-radius: var(--radius); font-weight: 600; cursor: pointer; text-decoration: none; transition: var(--transition); height: 42px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
.btn-primary { background: var(--primary); color: #111; border: none; }
.btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }
.btn-back { background: var(--danger); color: #fff; }
.btn-back:hover { background: var(--danger-hover); transform: translateY(-1px); }
.row { margin-bottom: 18px; }
@media (max-width: 768px) { .row { flex-direction: column; } .col-md-2, .col-md-10 { width: 100%; } }
}

</style>

<div class="col-md-12">  
  <div class="panel">
    <div class="panel-heading">
      <i class="fas fa-bolt"></i> 
      <?php echo $isUpdate ? 'Sửa Flash Sale Item' : 'Thêm Flash Sale Item Mới'; ?>
    </div>
    
    <div class="panel-body">
      <form method="post" action="<?php echo $action; ?>">

        <!-- Sản phẩm -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Sản phẩm</div>
          <div class="col-md-10">
            <select name="product_id" class="form-control" style="max-width:400px;" required <?php echo $isUpdate ? 'disabled' : ''; ?>>
              <option value="">-- Chọn sản phẩm Flash Sale --</option>
              <?php foreach($products as $product): ?>
                <option value="<?php echo $product->id; ?>" <?php echo $isUpdate && $record->product_id == $product->id ? "selected" : ""; ?>>
                  <?php echo htmlspecialchars($product->name); ?> 
                </option>
              <?php endforeach; ?>
            </select>
            <?php if ($isUpdate): ?>
                <input type="hidden" name="product_id" value="<?php echo $record->product_id; ?>">
            <?php endif; ?>
          </div>
        </div>

        <!-- Khung giờ -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Khung giờ</div>
          <div class="col-md-10">
            <select name="slot_id" class="form-control" style="max-width:300px;" required>
              <option value="">-- Chọn khung giờ Flash Sale --</option>
              <?php foreach($slots as $slot): ?>
                <option value="<?php echo $slot->id; ?>" <?php echo $isUpdate && $record->slot_id == $slot->id ? "selected" : ""; ?>>
                  <?php echo date("H:i", strtotime($slot->start_time)) . ' - ' . date("H:i", strtotime($slot->end_time)); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- Giá gốc (không chỉnh sửa) -->
        <div class="row">
        <div class="col-md-2" style="padding-bottom: 5px;">Giá gốc (₫)</div>
        <div class="col-md-10">
            <input type="number" 
                id="original_price" 
                class="form-control" 
                value="<?php echo $isUpdate ? $productPrice : ''; ?>" 
                disabled 
                style="max-width:300px;">
        </div>
        </div>





        <!-- Giá Flash -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Giá Flash (₫)</div>
          <div class="col-md-10">
            <input type="number" min="1" value="<?php echo $isUpdate ? $record->flash_price : ''; ?>" name="flash_price" class="form-control" placeholder="Nhập giá bán Flash Sale..." required style="max-width:300px;">
          </div>
        </div>

        <!-- SL Giới Hạn -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">SL Giới Hạn</div>
          <div class="col-md-10">
            <input type="number" min="1" value="<?php echo $isUpdate ? $record->qty_limit : 20; ?>" name="qty_limit" class="form-control" placeholder="Mặc định: 20" style="max-width:300px;">
          </div>
        </div>

        <?php if (!$isUpdate): ?>
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Ngày Flash Sale</div>
          <div class="col-md-10">
            <input type="date" value="<?php echo date('Y-m-d'); ?>" name="date" class="form-control" required style="max-width:300px;">
            <small style="color:var(--muted);">Chọn ngày chương trình Flash Sale diễn ra. **Không thể sửa sau khi tạo**.</small>
          </div>
        </div>
        <?php endif; ?>

        <!-- Nút hành động -->
        <div class="row" style="margin-top:25px;">
          <div class="col-md-2"></div>
          <div class="col-md-10" style="display:flex; align-items:center; gap:12px;">
            <a href="index.php?controller=flashsales" class="btn-back">
              <i class="fa fa-arrow-left"></i> Quay lại
            </a>  
            <button type="submit" class="btn-primary">
              <i class="fa fa-save"></i> <?php echo $isUpdate ? 'Lưu thay đổi' : 'Tạo Flash Sale'; ?>
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>


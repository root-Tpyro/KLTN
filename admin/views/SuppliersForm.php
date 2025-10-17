<?php  
// Load layout
$this->layoutPath = "Layout.php";
?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

.panel-body {
  padding: 24px;
}

.form-control, select, input[type="text"], input[type="email"], input[type="file"], textarea {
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

.row .col-md-2 {
  font-weight: 600;
  color: var(--text);
  display: flex;
  align-items: center;
}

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

.row {
  margin-bottom: 18px;
}

@media (max-width: 768px) {
  .row {
    flex-direction: column;
  }
  .col-md-2, .col-md-10 {
    width: 100%;
  }
}
</style>

<div class="col-md-12">  
  <div class="panel">
    <div class="panel-heading"><i class="fa fa-truck"></i> Thêm / Sửa Nhà Cung Cấp</div>
    <div class="panel-body">
      <form method="post" action="<?php echo $action; ?>" enctype="multipart/form-data">

        <!-- Tên nhà cung cấp -->
        <div class="row">
          <div class="col-md-2">Tên nhà cung cấp</div>
          <div class="col-md-10">
            <input type="text"
                   name="supplier_name"
                   value="<?php echo isset($record->supplier_name) ? $record->supplier_name : ''; ?>"
                   class="form-control"
                   placeholder="Nhập tên nhà cung cấp..."
                   required>
          </div>
        </div>

        <!-- Thương hiệu -->
        <div class="row">
          <div class="col-md-2">Thương hiệu</div>
          <div class="col-md-10">
            <input type="text"
                   name="brand_name"
                   value="<?php echo isset($record->brand_name) ? $record->brand_name : ''; ?>"
                   class="form-control"
                   placeholder="Nhập tên thương hiệu...">
          </div>
        </div>

        <!-- Số điện thoại -->
        <div class="row">
          <div class="col-md-2">Số điện thoại</div>
          <div class="col-md-10">
            <input type="text"
                   name="phone"
                   value="<?php echo isset($record->phone) ? $record->phone : ''; ?>"
                   class="form-control"
                   placeholder="Nhập số điện thoại liên hệ...">
          </div>
        </div>

        <!-- Email -->
        <div class="row">
          <div class="col-md-2">Email</div>
          <div class="col-md-10">
            <input type="email"
                   name="email"
                   value="<?php echo isset($record->email) ? $record->email : ''; ?>"
                   class="form-control"
                   placeholder="Nhập email nhà cung cấp...">
          </div>
        </div>

        <!-- Logo -->
        <div class="row">
          <div class="col-md-2">Logo</div>
          <div class="col-md-10">
            <input type="file" name="logo">
            <?php if(isset($record->logo) && $record->logo != "" && file_exists("../assets/upload/suppliers/".$record->logo)): ?>
              <div style="margin-top:10px;">
                <img src="../assets/upload/suppliers/<?php echo $record->logo; ?>" 
                     style="max-width:150px; border-radius:8px; border:1px solid var(--border);">
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Trạng thái -->
        <div class="row">
          <div class="col-md-2">Trạng thái</div>
          <div class="col-md-10">
            <select name="status" class="form-control" style="max-width:200px;">
              <option value="active" <?php if(isset($record->status) && $record->status == 'active') echo 'selected'; ?>>Hoạt động</option>
              <option value="inactive" <?php if(isset($record->status) && $record->status == 'inactive') echo 'selected'; ?>>Ngừng hoạt động</option>
            </select>
          </div>
        </div>

        <!-- Nút hành động -->
        <div class="row" style="margin-top:25px;">
          <div class="col-md-2"></div>
          <div class="col-md-10" style="display:flex; align-items:center; gap:12px;">
            <a href="javascript:history.back()" class="btn-back">
              <i class="fa fa-arrow-left"></i> Quay lại
            </a>  
            <button type="submit" class="btn-primary">
              <i class="fa fa-save"></i> Lưu nhà cung cấp
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>

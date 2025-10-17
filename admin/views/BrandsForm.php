<?php  
  // Load layout
  $this->layoutPath = "Layout.php";
?>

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
  margin-top: 20px;
  transition: var(--transition);
}
.panel:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.08); }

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

.panel-body { padding: 24px; }

.form-control, input[type="file"], textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  background: var(--surface);
  color: var(--text);
  transition: var(--transition);
  font-size: 15px;
}

.form-control:focus, input:focus, textarea:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(248,226,28,0.3);
  transform: scale(1.01);
}

.row .col-md-2 { font-weight: 600; display: flex; align-items: center; }
.btn-primary, .btn-back {
  display: inline-flex; align-items: center; justify-content: center;
  gap: 8px; padding: 10px 20px; border-radius: var(--radius);
  font-weight: 600; cursor: pointer; text-decoration: none;
  transition: var(--transition); height: 42px;
}
.btn-primary { background: var(--primary); color: #111; border: none; }
.btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }
.btn-back { background: var(--danger); color: #fff; }
.btn-back:hover { background: var(--danger-hover); transform: translateY(-1px); }
.row { margin-bottom: 18px; }

@media (max-width: 768px) {
  .row { flex-direction: column; }
  .col-md-2, .col-md-10 { width: 100%; }
}
.preview-img {
  margin-top: 10px;
  max-width: 150px;
  border-radius: 8px;
  border: 1px solid var(--border);
}
</style>

<div class="col-md-12">  
  <div class="panel">
    <div class="panel-heading"><i class="fa fa-tags"></i> Thêm / Sửa Thương Hiệu</div>
    <div class="panel-body">
      <form method="post" action="<?php echo $action; ?>" enctype="multipart/form-data">

        <!-- Tên thương hiệu -->
        <div class="row">
          <div class="col-md-2">Tên thương hiệu</div>
          <div class="col-md-10">
            <input type="text" name="name" id="name"
                   class="form-control" required
                   placeholder="Nhập tên thương hiệu..."
                   value="<?php echo isset($record->name)?$record->name:''; ?>">
          </div>
        </div>

        <!-- Slug -->
        <div class="row">
          <div class="col-md-2">Slug (URL)</div>
          <div class="col-md-10">
            <input type="text" name="slug" id="slug" 
                   class="form-control"
                   placeholder="Tự động tạo từ tên..." 
                   value="<?php echo isset($record->slug)?$record->slug:''; ?>">
          </div>
        </div>

        <!-- Logo -->
        <div class="row">
          <div class="col-md-2">Logo / Hình ảnh</div>
          <div class="col-md-10">
            <input type="file" name="logo" id="logo" accept="image/*">
            <?php if (!empty($record->logo) && file_exists($record->logo)): ?>
              <div><img src="<?php echo $record->logo; ?>" class="preview-img" id="logoPreview"></div>
            <?php else: ?>
              <img id="logoPreview" class="preview-img" style="display:none;">
            <?php endif; ?>
          </div>
        </div>

        <!-- Quốc gia -->
        <div class="row">
          <div class="col-md-2">Quốc gia</div>
          <div class="col-md-10">
            <input type="text" name="country" class="form-control"
                   placeholder="Nhập quốc gia..." 
                   value="<?php echo isset($record->country)?$record->country:''; ?>">
          </div>
        </div>

        <!-- Website -->
        <div class="row">
          <div class="col-md-2">Website</div>
          <div class="col-md-10">
            <input type="url" name="website_url" class="form-control"
                   placeholder="https://example.com"
                   value="<?php echo isset($record->website_url)?$record->website_url:''; ?>">
          </div>
        </div>

        <!-- Email -->
        <div class="row">
          <div class="col-md-2">Email</div>
          <div class="col-md-10">
            <input type="email" name="email" class="form-control"
                   placeholder="example@mail.com"
                   value="<?php echo isset($record->email)?$record->email:''; ?>">
          </div>
        </div>

        <!-- Số điện thoại -->
        <div class="row">
          <div class="col-md-2">Số điện thoại</div>
          <div class="col-md-10">
            <input type="text" name="phone" class="form-control"
                   placeholder="Nhập số điện thoại..."
                   value="<?php echo isset($record->phone)?$record->phone:''; ?>">
          </div>
        </div>

        <!-- Mô tả -->
        <div class="row">
          <div class="col-md-2">Mô tả</div>
          <div class="col-md-10">
            <textarea name="description" rows="4" class="form-control"
                      placeholder="Nhập mô tả thương hiệu..."><?php echo isset($record->description)?$record->description:''; ?></textarea>
          </div>
        </div>

        <!-- Trạng thái & Nổi bật -->
        <div class="row">
          <div class="col-md-2">Tùy chọn</div>
          <div class="col-md-10" style="display:flex; gap:25px; align-items:center;">
            <label><input type="checkbox" name="status" <?php if(isset($record->status)&&$record->status==1) echo "checked"; ?>> Hiển thị</label>
            <label><input type="checkbox" name="featured" <?php if(isset($record->featured)&&$record->featured==1) echo "checked"; ?>> Nổi bật</label>
          </div>
        </div>

        <!-- Thứ tự hiển thị -->
        <div class="row">
          <div class="col-md-2">Thứ tự</div>
          <div class="col-md-10">
            <input type="number" name="order_index" class="form-control" min="0"
                   value="<?php echo isset($record->order_index)?$record->order_index:0; ?>">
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
              <i class="fa fa-save"></i> Lưu thương hiệu
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- Auto slug + preview ảnh -->
<script>
document.getElementById('name').addEventListener('input', function() {
  let slug = this.value.toLowerCase()
    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
  document.getElementById('slug').value = slug;
});

document.getElementById('logo').addEventListener('change', function(e) {
  const file = e.target.files[0];
  const preview = document.getElementById('logoPreview');
  if (file) {
    const reader = new FileReader();
    reader.onload = function(event) {
      preview.src = event.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  } else {
    preview.style.display = 'none';
  }
});
</script>

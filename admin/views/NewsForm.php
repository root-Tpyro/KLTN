<?php  
// Load layout
$this->layoutPath = "Layout.php";
?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- CKEditor -->
<script src="/KLTN/assets/ckeditor/ckeditor.js"></script> <!-- đường dẫn chuẩn từ server -->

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

body { font-family: "Quicksand", sans-serif; background: var(--bg); color: var(--text); }

.panel { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; margin-top: 20px; transition: var(--transition);}
.panel:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.08); }

.panel-heading { background: var(--primary); color: #111; font-weight: 700; padding: 14px 20px; font-size: 18px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 10px;}
.panel-heading i { font-size: 18px; }

.panel-body { padding: 24px; }

.form-control, select, input[type="text"], input[type="number"], input[type="file"], textarea {
  width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: var(--radius); background: var(--surface); color: var(--text); font-size: 15px; transition: var(--transition);
}
.form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(248,226,28,0.3); transform: scale(1.01); }

.row { margin-bottom: 18px; }
.row .col-md-2 { font-weight: 600; display: flex; align-items: center; }
input[type="checkbox"] { accent-color: var(--primary); transform: scale(1.2); cursor: pointer; margin-right: 6px; }

.btn-primary, .btn-back { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 20px; border-radius: var(--radius); font-weight: 600; cursor: pointer; text-decoration: none; height: 42px; transition: var(--transition); box-shadow: 0 2px 6px rgba(0,0,0,0.05);}
.btn-primary { background: var(--primary); color: #111; border: none; }
.btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }
.btn-back { background: var(--danger); color: #fff; }
.btn-back:hover { background: var(--danger-hover); transform: translateY(-1px); }

.preview img { border-radius: 8px; width: 120px; border: 1px solid var(--border); }

@media (max-width: 768px) { .row { flex-direction: column; } .col-md-2, .col-md-10 { width: 100%; } }
</style>

<div class="col-md-12">  
  <div class="panel">
    <div class="panel-heading"><i class="fa fa-newspaper"></i> Thêm / Sửa Tin Tức</div>
    <div class="panel-body">
      <form method="post" enctype="multipart/form-data" action="<?php echo $action; ?>">

        <!-- Tiêu đề -->
        <div class="row">
          <div class="col-md-2">Tiêu đề tin tức</div>
          <div class="col-md-10">
            <input type="text" name="name" value="<?php echo isset($record->name)?$record->name:''; ?>" class="form-control" placeholder="Nhập tiêu đề tin tức..." required>
          </div>
        </div>

        <!-- Mô tả -->
        <div class="row">
          <div class="col-md-2">Mô tả ngắn</div>
          <div class="col-md-10">
            <textarea name="description" id="description" class="form-control" rows="4"><?php echo isset($record->description)?$record->description:''; ?></textarea>
          </div>
        </div>

        <!-- Nội dung -->
        <div class="row">
          <div class="col-md-2">Nội dung chi tiết</div>
          <div class="col-md-10">
            <textarea name="content" id="content" class="form-control" rows="6"><?php echo isset($record->content)?$record->content:''; ?></textarea>
          </div>
        </div>

        <!-- Tin nổi bật -->
        <div class="row">
          <div class="col-md-2"></div>
          <div class="col-md-10">
            <label style="display:flex; align-items:center; gap:8px;">
              <input type="checkbox" name="hot" id="hot" <?php if(isset($record->hot) && $record->hot==1) echo 'checked'; ?>>
              <span>Tin nổi bật (hiển thị ở trang chủ)</span>
            </label>
          </div>
        </div>

        <!-- Ảnh đại diện -->
        <div class="row">
          <div class="col-md-2">Ảnh đại diện</div>
          <div class="col-md-10">
            <input type="file" name="photo" id="photo">
            <?php if(isset($record->photo) && file_exists("assets/upload/news/".$record->photo)): ?>
              <div class="preview" style="margin-top:10px;">
                <img src="assets/upload/news/<?php echo $record->photo; ?>" alt="Preview">
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Nút hành động -->
        <div class="row" style="margin-top:25px;">
          <div class="col-md-2"></div>
          <div class="col-md-10" style="display:flex; align-items:center; gap:12px;">
            <a href="javascript:history.back()" class="btn-back"><i class="fa fa-arrow-left"></i> Quay lại</a>
            <button type="submit" class="btn-primary"><i class="fa fa-save"></i> Lưu tin tức</button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- Kích hoạt CKEditor -->
<script>
  CKEDITOR.replace('description');
  CKEDITOR.replace('content');
</script>

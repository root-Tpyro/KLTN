<?php  
  // Load layout
  $this->layoutPath = "Layout.php";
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
}
</style>
<?php
$brands = $this->modelListBrands();
$suppliers = $this->modelListSuppliers();
$categories = $this->modelListCategories();
?>

<div class="col-md-12">  
  <div class="panel">
    <div class="panel-heading"><i class="fa fa-box"></i> Thêm / Sửa Sản Phẩm</div>
    <div class="panel-body">
      <form method="post" action="<?php echo $action; ?>" enctype="multipart/form-data">

        <!-- Tên sản phẩm -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Tên sản phẩm</div>
          <div class="col-md-10">
            <input type="text" 
                   value="<?php echo isset($record->name)?$record->name:''; ?>" 
                   name="name" 
                   class="form-control" 
                   placeholder="Nhập tên sản phẩm..." 
                   required>
          </div>
        </div>

      <!-- Danh mục -->
      <div class="row">
        <div class="col-md-2" style="padding-bottom: 5px;">Danh mục</div>
        <div class="col-md-10">
          <select name="category_id" class="form-control" style="max-width:300px;">
            <?php
              $categories = $this->modelListCategories();
              foreach($categories as $category):
                  // Nhóm danh mục con theo danh mục cha
                  echo '<optgroup label="'.$category->name.'">';
                  $subs = $this->modelListCategoriesSub($category->id);
                  foreach($subs as $sub):
                      $selected = isset($record->category_id) && $record->category_id == $sub->id ? "selected" : "";
                      echo '<option value="'.$sub->id.'" '.$selected.'>'.$sub->name.'</option>';
                  endforeach;
                  echo '</optgroup>';
              endforeach;
            ?>
          </select>
        </div>
      </div>

        
        <!-- Thương hiệu -->
        <div class="row">
            <div class="col-md-2" style="padding-bottom: 5px;">Thương hiệu</div>
            <div class="col-md-10">
                <select name="brand_id" class="form-control" style="max-width:300px;">
                    <option value="">-- Chọn thương hiệu --</option>
                    <?php foreach($brands as $b): ?>
                        <option value="<?php echo $b->id; ?>" 
                            <?php echo isset($record->brand_id) && $record->brand_id == $b->id ? "selected" : ""; ?>>
                            <?php echo $b->name; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Nhà cung cấp -->
        <div class="row">
            <div class="col-md-2" style="padding-bottom: 5px;">Nhà cung cấp</div>
            <div class="col-md-10">
                <select name="supplier_id" class="form-control" style="max-width:300px;">
                    <option value="">-- Chọn nhà cung cấp --</option>
                    <?php foreach($suppliers as $s): ?>
                        <option value="<?php echo $s->id; ?>"
                            <?php echo isset($record->supplier_id) && $record->supplier_id == $s->id ? "selected" : ""; ?>>
                            <?php echo $s->supplier_name; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>





        <!-- Giá -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Giá</div>
          <div class="col-md-10">
            <input type="number" 
                   min="0"
                   step="0.01"
                   value="<?php echo isset($record->price)?$record->price:''; ?>" 
                   name="price" 
                   class="form-control" 
                   placeholder="Nhập giá sản phẩm...">
          </div>
        </div>

        <!-- Giảm giá -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Giảm giá (%)</div>
          <div class="col-md-10">
            <input type="number" 
                   min="0"
                   max="100"
                   value="<?php echo isset($record->discount)?$record->discount:''; ?>" 
                   name="discount" 
                   class="form-control" 
                   placeholder="Nhập phần trăm giảm giá...">
          </div>
        </div>
        
        <!-- Giá nhập -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Giá nhập</div>
          <div class="col-md-10">
            <input type="number" 
                  min="0"
                  step="0.01"
                  value="<?php echo (isset($record->import_price) && $record->import_price !== null) ? $record->import_price : ''; ?>" 
                  name="import_price" 
                  class="form-control" 
                  placeholder="Nhập giá nhập của sản phẩm...">
          </div>
        </div>

        <!-- Ảnh sản phẩm -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Ảnh</div>
          <div class="col-md-10">
            <input type="file" name="photo">
            <?php if(isset($record->photo) && $record->photo != "" && file_exists("assets/upload/products/".$record->photo)): ?>
              <div style="margin-top:10px;">
                <img src="assets/upload/products/<?php echo $record->photo; ?>" style="max-width:150px; border-radius:8px; border:1px solid var(--border);">
              </div>
            <?php endif; ?>
          </div>
        </div>

        

        <!-- Mô tả -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom: 5px;">Mô tả</div>
          <div class="col-md-10">
            <textarea name="description"  id="description" class="form-control" rows="4" placeholder="Nhập mô tả sản phẩm..."><?php echo isset($record->description)?$record->description:''; ?></textarea>
          </div>
        </div>

        <!-- Nội dung chi tiết (CKEditor) -->
        <div class="row">
          <div class="col-md-2">Nội dung</div>
          <div class="col-md-10">
            <textarea name="content" id="content" class="form-control" rows="6" placeholder="Nhập nội dung chi tiết sản phẩm..."><?php echo isset($record->content)?$record->content:''; ?></textarea>
          </div>
        </div>

        <!-- Hiển thị ở trang chủ -->
        <div class="row">
          <div class="col-md-2"></div>
          <div class="col-md-10">
            <label style="display:flex; align-items:center; gap:8px;">
              <input type="checkbox" 
                     <?php if(isset($record->hot) && $record->hot==1): ?> checked <?php endif; ?> 
                     name="hot" id="hot">
              <span>Hiển thị sản phẩm này ở trang chủ</span>
            </label>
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
              <i class="fa fa-save"></i> Lưu sản phẩm
            </button>
  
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
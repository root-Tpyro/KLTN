<?php 
  // Load layout
  $this->layoutPath = "Layout.php";
  $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
?>

<!-- Font Awesome -->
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
  --edit: #3B82F6;
  --delete: #EF4444;
}

body {
  font-family: "Quicksand", sans-serif;
  background: var(--bg);
  color: var(--text);
}

/* Heading */
h2 {
  font-weight: 700;
  color: var(--text);
  margin-bottom: 20px;
}

/* Search bar */
.search-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  margin-bottom: 15px;
}
.search-form {
  display: flex;
  align-items: center;
  gap: 8px;
}
.search-form input[type="text"] {
  width: 260px;
  padding: 10px 14px;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  font-size: 15px;
  transition: var(--transition);
}
.search-form input[type="text"]:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(248, 226, 28, 0.2);
}

/* Icon buttons (cơ bản) */
.icon-btn {
  height: 42px;
  width: 42px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  background: var(--surface);
  cursor: pointer;
  transition: var(--transition);
  font-size: 18px;
  color: var(--text);
}
.icon-btn:hover {
  background: var(--primary);
  color: #111;
  border-color: var(--primary);
  transform: translateY(-1px);
}
.icon-btn i {
  pointer-events: none;
}

/* Nút tìm kiếm và reset */
.search-form button.icon-btn {
  background: var(--primary);
  color: #111;
  border-color: var(--primary);
  font-weight: 600;
}
.search-form button.icon-btn:hover {
  background: var(--primary-hover);
  transform: translateY(-1px);
}
.search-form a.icon-btn {
  background: var(--surface);
  color: var(--text);
  border: 1px solid var(--border);
}
.search-form a.icon-btn:hover {
  background: var(--primary);
  color: #111;
  border-color: var(--primary);
}

/* Nút thêm */
.btn-primary {
  background: var(--primary);
  color: #111;
  font-weight: 600;
  border: none;
  padding: 10px 20px;
  border-radius: var(--radius);
  transition: var(--transition);
  white-space: nowrap;
}
.btn-primary:hover {
  background: var(--primary-hover);
  transform: translateY(-1px);
}

/* Table */
.table {
  width: 100%;
  border-collapse: collapse;
  background: var(--surface);
  border-radius: var(--radius);
  overflow: hidden;
  box-shadow: var(--shadow);
}
.table th {
  background: var(--primary);
  color: #111;
  padding: 12px;
  text-align: left;
  font-weight: 700;
}
.table td {
  padding: 12px;
  border-bottom: 1px solid var(--border);
  vertical-align: middle;
}
.table tr:hover {
  background: #FFFDE7;
}

/* Icon trạng thái Yes/No */
.status-icon {
  font-size: 20px;
  transition: transform 0.2s ease;
}
.status-icon.yes {
  color: #16A34A;
}
.status-icon.no {
  color: #DC2626;
}
.status-icon:hover {
  transform: scale(1.1);
}

/* Action buttons */
.action-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 8px;
  cursor: pointer;
  transition: var(--transition);
  margin: 0 4px;
  border: none;
  text-decoration: none;
}
.btn-edit {
  background: var(--edit);
}
.btn-edit:hover {
  background: #2563EB;
  transform: translateY(-1px);
}
.btn-delete {
  background: var(--delete);
}
.btn-delete:hover {
  background: #DC2626;
  transform: translateY(-1px);
}
.btn-edit i,
.btn-delete i {
  font-size: 16px;
  color: #fff;
}

/* Pagination */
.pagination {
  display: flex;
  gap: 6px;
  list-style: none;
  margin-top: 20px;
  justify-content: center;
  padding: 0;
}
.pagination li a {
  display: block;
  padding: 8px 14px;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  background: var(--surface);
  color: var(--text);
  font-weight: 500;
  transition: var(--transition);
}
.pagination li a:hover {
  background: var(--primary);
  color: #111;
}
.pagination li.active a {
  background: var(--primary);
  color: #111;
  border-color: var(--primary);
  font-weight: 700;
  pointer-events: none;
}

a {
  color: var(--text);
  text-decoration: none;
  font-weight: 600;
  transition: var(--transition);
}
a:hover {
  text-decoration: none;
}
</style>

<div class="col-md-12">
  <h2>Danh mục sản phẩm</h2>

  <div class="search-bar">
    <form method="get" action="index.php" class="search-form">
      <input type="hidden" name="controller" value="categories">
      <input type="hidden" name="action" value="index">
      <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Nhập tên danh mục..." />

      <!-- Icon search -->
      <button type="submit" class="icon-btn" title="Tìm kiếm">
        <i class="fas fa-search"></i>
      </button>

      <!-- Icon reset -->
      <a href="index.php?controller=categories" class="icon-btn" title="Làm mới">
        <i class="fas fa-rotate-right"></i>
      </a>
    </form>

    <a href="index.php?controller=categories&action=create" class="btn-primary">
      + Thêm danh mục
    </a>
  </div>

  <!-- Bảng danh mục -->
  <table class="table">
    <tr>
      <th>Tên</th>
      <th style="width: 180px; text-align:center;">Hiển thị trang chủ</th>
      <th style="width: 180px; text-align:center;">Chức năng</th>
    </tr>

    <?php if(!empty($data)): ?>
      <?php foreach($data as $rows): ?>
      <tr>
        <td><?php echo $rows->name; ?></td>
        <td style="text-align:center;">
          <?php 
            echo $rows->displayhomepage==1 
              ? "<i class='fas fa-check-circle status-icon yes' title='Hiển thị'></i>" 
              : "<i class='fas fa-times-circle status-icon no' title='Không hiển thị'></i>"; 
          ?>
        </td>
        <td style="text-align:center;">
          <a href="index.php?controller=categories&action=update&id=<?php echo $rows->id; ?>" 
             class="action-btn btn-edit" title="Chỉnh sửa">
            <i class="fas fa-pen"></i>
          </a>
          <a href="index.php?controller=categories&action=delete&id=<?php echo $rows->id; ?>" 
             class="action-btn btn-delete" title="Xóa" 
             onclick="return window.confirm('Bạn có chắc muốn xóa danh mục này?');">
            <i class="fas fa-trash"></i>
          </a>
        </td>
      </tr>

      <?php 
        $dataSub = $this->modelListCategoriesSub($rows->id);
        foreach($dataSub as $rowsSub): 
      ?>
      <tr>
        <td style="padding-left: 30px;">↳ <?php echo $rowsSub->name; ?></td>
        <td style="text-align:center;">
          <?php 
            echo $rowsSub->displayhomepage==1 
              ? "<i class='fas fa-check-circle status-icon yes' title='Hiển thị'></i>" 
              : "<i class='fas fa-times-circle status-icon no' title='Không hiển thị'></i>"; 
          ?>
        </td>
        <td style="text-align:center;">
          <a href="index.php?controller=categories&action=update&id=<?php echo $rowsSub->id; ?>" 
             class="action-btn btn-edit" title="Chỉnh sửa">
            <i class="fas fa-pen"></i>
          </a>
          <a href="index.php?controller=categories&action=delete&id=<?php echo $rowsSub->id; ?>" 
             class="action-btn btn-delete" title="Xóa" 
             onclick="return window.confirm('Bạn có chắc muốn xóa danh mục này?');">
            <i class="fas fa-trash"></i>
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="3" style="text-align:center; color:var(--muted);">Không tìm thấy danh mục nào.</td></tr>
    <?php endif; ?>
  </table>

  <!-- Pagination -->
  <ul class="pagination">
    <li class="disabled"><a href="#">Trang</a></li>
    <?php 
      $currentPage = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
      for($i = 1; $i <= $numPage; $i++): 
        $active = ($i == $currentPage) ? "active" : "";
    ?>
      <li class="<?php echo $active; ?>">
        <a href="index.php?controller=categories&page=<?php echo $i; ?>&key=<?php echo urlencode($key); ?>">
          <?php echo $i; ?>
        </a>
      </li>
    <?php endfor; ?>
  </ul>
</div>

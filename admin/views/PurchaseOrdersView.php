<?php
// Load layout
$this->layoutPath = "Layout.php";
$key = isset($_GET["key"]) ? trim($_GET["key"]) : "";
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
  --edit: #3B82F6;
  --delete: #EF4444;
  --success: #10B981;
}
body {
  font-family: "Quicksand", sans-serif;
  background: var(--bg);
  color: var(--text);
}
h2 { font-weight: 700; margin-bottom: 20px; }

.search-bar {
  display: flex; align-items: center; justify-content: space-between;
  gap: 10px; margin-bottom: 20px;
}
.search-bar form { display: flex; gap: 10px; flex: 1; }
.search-bar input[type="text"] {
  flex: 1; max-width: 400px; padding: 10px 14px;
  border: 1px solid var(--border); border-radius: var(--radius);
  font-size: 15px; transition: var(--transition);
}
.search-bar input[type="text"]:focus {
  outline: none; border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(248,226,28,0.2);
}
.icon-btn {
  height: 42px; width: 42px; display: flex; align-items: center;
  justify-content: center; border-radius: var(--radius);
  border: 1px solid var(--border); background: var(--surface);
  cursor: pointer; transition: var(--transition); font-size: 18px; color: var(--text);
}
.icon-btn:hover {
  background: var(--primary); color: #111; border-color: var(--primary);
  transform: translateY(-1px);
}
.search-bar button.icon-btn { background: var(--primary); color: #111; border-color: var(--primary); }
.search-bar button.icon-btn:hover { background: var(--primary-hover); }

.btn-primary {
  background: var(--primary); color: #111; font-weight: 600;
  border: none; padding: 10px 20px; border-radius: var(--radius);
  transition: var(--transition); text-decoration: none;
}
.btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }

.table {
  width: 100%; border-collapse: collapse; background: var(--surface);
  border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow);
}
.table th { background: var(--primary); color: #111; padding: 12px; text-align: center; font-weight: 700; }
.table td { padding: 12px; border-bottom: 1px solid var(--border); text-align: center; vertical-align: middle; }
.table tr:hover { background: #FFFDE7; }

.status-icon { font-size: 20px; transition: transform 0.2s ease; }
.status-icon.yes { color: #16A34A; }
.status-icon.no { color: #DC2626; }
.status-icon:hover { transform: scale(1.1); }

.action-btn {
  display: inline-flex; align-items: center; justify-content: center;
  width: 36px; height: 36px; border-radius: 8px; cursor: pointer;
  transition: var(--transition); margin: 0 4px; border: none; text-decoration: none;
}
.btn-view { background: var(--success); }
.btn-view:hover { background: #059669; }
.btn-delete { background: var(--delete); }
.btn-delete:hover { background: #DC2626; }
.btn-view i, .btn-delete i { font-size: 16px; color: #fff; }

.pagination {
  display: flex; gap: 6px; list-style: none; margin-top: 20px;
  justify-content: center; padding: 0;
}
.pagination li a {
  display: block; padding: 8px 14px; border-radius: var(--radius);
  border: 1px solid var(--border); background: var(--surface);
  color: var(--text); font-weight: 500; transition: var(--transition);
}
.pagination li a:hover { background: var(--primary); color: #111; }
.pagination li.active a {
  background: var(--primary); color: #111; font-weight: 700; pointer-events: none;
}
a { text-decoration: none; }

.alert {
  padding: 12px 18px;
  border-radius: var(--radius);
  margin-bottom: 16px;
  font-weight: 600;
}
.alert-success { background: #D1FAE5; color: #065F46; border-left: 5px solid #10B981; }
.alert-error { background: #FEE2E2; color: #7F1D1D; border-left: 5px solid #DC2626; }
</style>

<div class="col-md-12">
  <h2><i class="fa fa-clipboard-list"></i> Danh sách phiếu nhập</h2>

  <!-- Thông báo -->
  <?php if (!empty($_SESSION["success"])): ?>
    <div class="alert alert-success"><?php echo $_SESSION["success"]; unset($_SESSION["success"]); ?></div>
  <?php endif; ?>
  <?php if (!empty($_SESSION["error"])): ?>
    <div class="alert alert-error"><?php echo $_SESSION["error"]; unset($_SESSION["error"]); ?></div>
  <?php endif; ?>

  <!-- Thanh tìm kiếm + thêm mới -->
  <div class="search-bar">
    <form method="get" action="index.php">
      <input type="hidden" name="controller" value="purchaseorders">
      <input type="hidden" name="action" value="index">
      <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Nhập tên nhà cung cấp..." />
      <button type="submit" class="icon-btn" title="Tìm kiếm"><i class="fas fa-search"></i></button>
      <a href="index.php?controller=purchaseorders" class="icon-btn" title="Làm mới"><i class="fas fa-rotate-right"></i></a>
    </form>
    <a href="index.php?controller=stock" class="btn-primary">
      <i class="fa fa-warehouse"></i> Xem tồn kho
    </a>

    <a href="index.php?controller=purchaseorders&action=create" class="btn-primary"><i class="fa fa-plus"></i> Tạo phiếu nhập</a>
  </div>

  <!-- Bảng dữ liệu -->
  <table class="table">
    <tr>
      <th>Mã phiếu</th>
      <th>Nhà cung cấp</th>
      <th>Tổng tiền</th>
      <th>Ngày nhập</th>
      <th>Trạng thái thanh toán</th>
      <th>Chức năng</th>
    </tr>
    <?php if (!empty($data)): ?>
      <?php foreach ($data as $rows): ?>
        <tr>
          <td>#<?php echo $rows->id; ?></td>
          <td><?php echo htmlspecialchars($this->getSupplierName($rows->supplier_id)); ?></td>
          <td><?php echo number_format($rows->total_amount, 0, ',', '.'); ?> ₫</td>
          <td><?php echo date("d/m/Y", strtotime($rows->import_date)); ?></td>
          <td>
            <?php 
              echo ($rows->payment_status === 'Đã thanh toán')
                ? "<i class='fas fa-check-circle status-icon yes' title='Đã thanh toán'></i>"
                : "<i class='fas fa-times-circle status-icon no' title='Chưa thanh toán'></i>";
            ?>
          </td>
          <td>
            <a href="index.php?controller=purchaseorders&action=detail&id=<?php echo $rows->id; ?>" 
               class="action-btn btn-view" title="Xem chi tiết">
              <i class="fas fa-eye"></i>
            </a>
            <a href="index.php?controller=purchaseorders&action=delete&id=<?php echo $rows->id; ?>" 
               class="action-btn btn-delete" 
               title="Xóa" 
               onclick="return window.confirm('Bạn có chắc muốn xóa phiếu nhập này?');">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:20px;">Không tìm thấy phiếu nhập nào.</td></tr>
    <?php endif; ?>
  </table>

  <!-- Phân trang -->
  <?php if ($numPage > 1): ?>
    <ul class="pagination">
      <?php
        $currentPage = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
        for ($i = 1; $i <= $numPage; $i++):
          $active = ($i == $currentPage) ? "active" : "";
      ?>
        <li class="<?php echo $active; ?>">
          <a href="index.php?controller=purchaseorders&page=<?php echo $i; ?>&key=<?php echo urlencode($key); ?>"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  <?php endif; ?>
</div>

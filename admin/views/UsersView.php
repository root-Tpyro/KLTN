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
    --shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    --transition: all 0.25s ease;
    --edit: #3B82F6;
    --delete: #EF4444;
  }

  body {
    font-family: "Quicksand", sans-serif;
    background: var(--bg);
    color: var(--text);
  }

  h2 {
    font-weight: 700;
    color: var(--text);
    margin-bottom: 20px;
  }

  /* Search bar */
  .search-bar {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-bottom: 15px;
  }

  .search-bar form {
    flex: 1;
    display: flex;
    gap: 10px;
  }

  .search-bar input[type="text"] {
    flex: 1;
    max-width: 400px;
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    font-size: 15px;
    transition: var(--transition);
  }

  .search-bar input[type="text"]:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(248, 226, 28, 0.2);
  }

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
  }

  .search-bar button.icon-btn {
    background: var(--primary);
    color: #111;
    border-color: var(--primary);
  }

  .search-bar button.icon-btn:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
  }

  .btn-primary {
    background: var(--primary);
    color: #111;
    font-weight: 600;
    border: none;
    padding: 10px 20px;
    border-radius: var(--radius);
    transition: var(--transition);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    text-decoration: none;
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

  /* Action buttons (icons) */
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
  }

  a {
    text-decoration: none;
  }

  a:hover {
    text-decoration: none;
  }

  /* Công tắc bật/tắt trạng thái */
  .switch {
    position: relative;
    display: inline-block;
    width: 46px;
    height: 24px;
  }

  .switch input {
    opacity: 0;
    width: 0;
    height: 0;
  }

  .slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #e5e7eb;
    transition: .3s;
    border-radius: 34px;
    box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.2);
  }

  .slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .3s;
    border-radius: 50%;
  }

  input:checked+.slider {
    background-color: #16a34a;
  }

  input:checked+.slider:before {
    transform: translateX(22px);
  }

  .slider:hover {
    box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.15);
  }
</style>

<div class="col-md-12">
  <h2>Danh sách người dùng</h2>

  <div class="search-bar">
    <form method="get" action="index.php">
      <input type="hidden" name="controller" value="users">
      <input type="hidden" name="action" value="index">
      <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Nhập tên người dùng..." />
      <button type="submit" class="icon-btn" title="Tìm kiếm">
        <i class="fas fa-search"></i>
      </button>
      <a href="index.php?controller=users" class="icon-btn" title="Làm mới">
        <i class="fas fa-rotate-right"></i>
      </a>
    </form>
    <a href="index.php?controller=users&action=create" class="btn-primary" style="margin-left:auto;">
      + Thêm người dùng
    </a>
  </div>

  <table class="table">
    <tr>
      <th style="width:80px;">ID</th>
      <th>Họ và tên</th>
      <th>Email</th>
      <th>Số điện thoại</th>
      <th>Địa chỉ</th>
      <th>Giới tính</th>

      <th>Mật khẩu</th>

      <th>Vai trò</th>
      <th style="width:120px; text-align:center;">Trạng thái</th>

      <th style="width:200px; text-align:center;">Chức năng</th>
    </tr>

    <?php if (!empty($data)): ?>
      <?php foreach ($data as $rows): ?>
        <tr>
          <td><?php echo htmlspecialchars($rows->id); ?></td>
          <td><?php echo htmlspecialchars($rows->name); ?></td>
          <td><?php echo htmlspecialchars($rows->email); ?></td>
          <td><?php echo htmlspecialchars($rows->phone ?? '—'); ?></td>
          <td><?php echo htmlspecialchars($rows->address ?? '—'); ?></td>
          <td>
            <?php
            if ($rows->gender == 'male') echo 'Nam';
            elseif ($rows->gender == 'female') echo 'Nữ';
            elseif ($rows->gender == 'other') echo 'Khác';
            else echo '—';
            ?>
          </td>


          <td>********</td>
          <td><?php echo htmlspecialchars($rows->role_name ?? '—'); ?></td>
          <td style="text-align:center;">
            <form action="index.php?controller=users&action=toggleStatus&id=<?php echo $rows->id; ?>" method="post" class="status-form">
              <label class="switch">
                <input type="checkbox" onchange="this.form.submit()" <?php echo isset($rows->status) && $rows->status ? 'checked' : ''; ?>>
                <span class="slider"></span>
              </label>
            </form>
          </td>

          <td style="text-align:center;">
            <!-- Nút sửa -->
            <a href="index.php?controller=users&action=update&id=<?php echo $rows->id; ?>"
              class="action-btn btn-edit" title="Chỉnh sửa">
              <i class="fas fa-pen"></i>
            </a>



            <!-- Nút xóa -->
            <a href="index.php?controller=users&action=delete&id=<?php echo $rows->id; ?>"
              class="action-btn btn-delete" title="Xóa"
              onclick="return window.confirm('Bạn có chắc muốn xóa người dùng này?');">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="6" style="text-align:center; color:var(--muted);">
          Không tìm thấy người dùng nào.
        </td>
      </tr>
    <?php endif; ?>
  </table>



  <ul class="pagination">
    <li class="disabled"><a href="#">Trang</a></li>
    <?php
    $currentPage = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
    for ($i = 1; $i <= $numPage; $i++):
      $active = ($i == $currentPage) ? "active" : "";
    ?>
      <li class="<?php echo $active; ?>">
        <a href="index.php?controller=users&page=<?php echo $i; ?>&key=<?php echo urlencode($key); ?>">
          <?php echo $i; ?>
        </a>
      </li>
    <?php endfor; ?>
  </ul>
</div>
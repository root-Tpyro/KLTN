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
    --success: #16A34A;
    --warning: #F59E0B;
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

  /* Icon buttons */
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
    text-decoration: none;
  }

  .icon-btn:hover {
    background: var(--primary);
    color: #111;
    border-color: var(--primary);
    transform: translateY(-1px);
  }

  /* Search button vàng */
  .search-bar button.icon-btn {
    background: var(--primary);
    color: #111;
    border-color: var(--primary);
  }

  .search-bar button.icon-btn:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
  }

  /* Add button */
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

  .table td img {
    display: block;
    margin: 0 auto;
    border-radius: 8px;
    max-width: 60px;
    max-height: 60px;
  }

  /* Badge */
  .badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 12px;
    text-align: center;
  }

  .badge-active { background: var(--success); color: #fff; }
  .badge-inactive { background: var(--muted); color: #fff; }
  .badge-featured { background: var(--warning); color: #fff; }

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

  .btn-edit { background: var(--edit); }
  .btn-edit:hover { background: #2563EB; transform: translateY(-1px); }

  .btn-delete { background: var(--delete); }
  .btn-delete:hover { background: #DC2626; transform: translateY(-1px); }

  .btn-edit i, .btn-delete i {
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
    text-decoration: none;
  }

  .pagination li a:hover {
    background: var(--primary);
    color: #111;
  }

  .pagination .disabled a {
    opacity: 0.6;
    cursor: not-allowed;
  }

  .pagination li.active a {
    background: var(--primary);
    color: #111;
    border-color: var(--primary);
    font-weight: 700;
    pointer-events: none;
  }

  a {
    text-decoration: none;
  }
</style>

<div class="col-md-12">
  <h2>Danh sách Thương hiệu</h2>

  <div class="search-bar">
    <form method="get" action="index.php">
      <input type="hidden" name="controller" value="brands">
      <input type="hidden" name="action" value="index">
      <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Tìm kiếm thương hiệu..." />
      <button type="submit" class="icon-btn" title="Tìm kiếm">
        <i class="fas fa-search"></i>
      </button>
      <a href="index.php?controller=brands" class="icon-btn" title="Làm mới">
        <i class="fas fa-rotate-right"></i>
      </a>
    </form>
    <a href="index.php?controller=brands&action=create" class="btn-primary" style="margin-left:auto;">
      + Thêm thương hiệu
    </a>
  </div>

  <table class="table">
    <tr>
      <th style="width:70px; text-align:center;">Logo</th>
      <th>Tên thương hiệu</th>
      <th>Slug</th>
      <th>Quốc gia</th>
      <th>Email</th>
      <th>Website</th>
      <th>Trạng thái</th>
      <th>Nổi bật</th>
      <th>Thứ tự</th>
      <th style="width:120px; text-align:center;">Chức năng</th>
    </tr>
    <?php if (!empty($data)): ?>
      <?php foreach ($data as $rows): ?>
        <tr>
          <td style="text-align:center;">
            <?php if (!empty($rows->logo) && file_exists("../assets/upload/brands/" . $rows->logo)): ?>
              <img src="../assets/upload/brands/<?php echo $rows->logo; ?>" alt="">
            <?php endif; ?>
          </td>
          <td><?php echo htmlspecialchars($rows->name); ?></td>
          <td><?php echo htmlspecialchars($rows->slug); ?></td>
          <td><?php echo htmlspecialchars($rows->country); ?></td>
          <td><?php echo htmlspecialchars($rows->email); ?></td>
          <td><a href="<?php echo htmlspecialchars($rows->website_url); ?>" target="_blank"><?php echo htmlspecialchars($rows->website_url); ?></a></td>
          <td>
            <span class="badge <?php echo $rows->status ? 'badge-active' : 'badge-inactive'; ?>">
              <?php echo $rows->status ? 'Hiển thị' : 'Ẩn'; ?>
            </span>
          </td>
          <td>
            <?php if ($rows->featured): ?>
              <span class="badge badge-featured">Nổi bật</span>
            <?php else: ?>
              <span class="badge badge-inactive">Thường</span>
            <?php endif; ?>
          </td>
          <td style="text-align:center;"><?php echo (int)$rows->order_index; ?></td>
          <td style="text-align:center;">
            <a href="index.php?controller=brands&action=update&id=<?php echo $rows->id; ?>" 
               class="action-btn btn-edit" title="Sửa">
              <i class="fas fa-pen"></i>
            </a>
            <a href="index.php?controller=brands&action=delete&id=<?php echo $rows->id; ?>" 
               class="action-btn btn-delete" 
               onclick="return confirm('Bạn có chắc chắn muốn xóa thương hiệu này?');" 
               title="Xóa">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="10" style="text-align:center; color:var(--muted); padding:20px;">
          Không có thương hiệu nào được tìm thấy.
        </td>
      </tr>
    <?php endif; ?>
  </table>

  <!-- Pagination -->
  <ul class="pagination">
    <li class="disabled"><a href="#">Trang</a></li>
    <?php
      $currentPage = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
      for ($i = 1; $i <= $numPage; $i++):
        $active = ($i == $currentPage) ? "active" : "";
    ?>
      <li class="<?php echo $active; ?>">
        <a href="index.php?controller=brands&page=<?php echo $i; ?>&key=<?php echo urlencode($key); ?>">
          <?php echo $i; ?>
        </a>
      </li>
    <?php endfor; ?>
  </ul>
</div>

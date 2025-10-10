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

  /* Heading */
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

  /* Icon buttons (đồng bộ với Product) */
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

  .icon-btn i {
    pointer-events: none;
  }

  /* Nút tìm kiếm màu vàng */
  .search-bar button.icon-btn {
    background: var(--primary);
    color: #111;
    border-color: var(--primary);
    transition: var(--transition);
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
  }

  /* Action buttons */
  .action-btn {
    border: none;
    padding: 6px 14px;
    border-radius: var(--radius);
    font-weight: 600;
    color: #fff;
    cursor: pointer;
    transition: var(--transition);
    margin: 0 4px;
    text-decoration: none;
  }

  .btn-edit {
    background: var(--edit);
  }

  .btn-edit:hover {
    background: #2563EB;
  }

  .btn-delete {
    background: var(--delete);
  }

  .btn-delete:hover {
    background: #DC2626;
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

  /* Yes / No */
  .yes {
    color: #16A34A;
    font-weight: 600;
  }

  .no {
    color: #DC2626;
    font-weight: 600;
  }

  a {
    text-decoration: none;
  }

  a:hover {
    text-decoration: none;
  }
</style>

<div class="col-md-12">
  <h2>Danh sách tin tức</h2>

  <!-- Search + Add -->
  <div class="search-bar">
    <form method="get" action="index.php">
      <input type="hidden" name="controller" value="news">
      <input type="hidden" name="action" value="index">
      <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Nhập tiêu đề tin tức..." />

      <button type="submit" class="icon-btn" title="Tìm kiếm">
        <i class="fas fa-search"></i>
      </button>

      <a href="index.php?controller=news" class="icon-btn" title="Làm mới">
        <i class="fas fa-rotate-right"></i>
      </a>
    </form>

    <a href="index.php?controller=news&action=create" class="btn-primary" style="margin-left:auto;">
      + Thêm tin tức
    </a>
  </div>

  <!-- Bảng tin tức -->
  <table class="table">
    <tr>
      <th style="width: 100px; text-align:center">Ảnh</th>
      <th>Tiêu đề</th>
      <th style="width: 120px; text-align:center">Nổi bật</th>
      <th style="width: 200px; text-align:center;">Chức năng</th>
    </tr>

    <?php if (!empty($data)): ?>
      <?php foreach ($data as $rows): ?>
        <tr>
          <td style="text-align:center;">
            <?php if (file_exists("../assets/upload/news/" . $rows->photo)): ?>
              <img src="../assets/upload/news/<?php echo $rows->photo; ?>" style="width: 90px;">
            <?php endif; ?>
          </td>
          <td><?php echo $rows->name; ?></td>
          <td style="text-align:center;">
            <?php echo $rows->hot == 1 ? "<span class='yes'>Yes</span>" : "<span class='no'>No</span>"; ?>
          </td>
          <td style="text-align:center;">
            <a href="index.php?controller=news&action=update&id=<?php echo $rows->id; ?>" class="action-btn btn-edit">Sửa</a>
            <a href="index.php?controller=news&action=delete&id=<?php echo $rows->id; ?>" class="action-btn btn-delete" onclick="return window.confirm('Bạn có chắc muốn xóa tin tức này?');">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="4" style="text-align:center; color:var(--muted);">Không có tin tức nào.</td>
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
        <a href="index.php?controller=news&page=<?php echo $i; ?>&key=<?php echo urlencode($key); ?>">
          <?php echo $i; ?>
        </a>
      </li>
    <?php endfor; ?>
  </ul>
</div>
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
    --hide: #F87171;
    --show: #22C55E;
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

  /* --- Search bar --- */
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

  /* --- Table --- */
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

  textarea {
    width: 100%;
    border-radius: var(--radius);
    border: 1px solid var(--border);
    padding: 8px;
    resize: vertical;
    font-size: 14px;
    font-family: inherit;
  }

  textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 2px rgba(248, 226, 28, 0.25);
  }

  /* --- Buttons --- */
  .btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 38px;
    width: 38px;
    border-radius: var(--radius);
    border: none;
    cursor: pointer;
    transition: var(--transition);
    font-size: 18px;
  }

  .btn-send {
    background: var(--primary);
    color: #111;
  }

  .btn-send:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
  }

  .btn-hide {
    background: var(--hide);
    color: #fff;
  }

  .btn-hide:hover {
    background: #dc2626;
  }

  .btn-show {
    background: var(--show);
    color: #fff;
  }

  .btn-show:hover {
    background: #16a34a;
  }

  /* --- Pagination --- */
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

  a {
    text-decoration: none;
  }

.rating-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 3px;
    color: #fff;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: bold;
    min-width: 38px;
}

/* Màu theo mức */
.rating-5 { background: #F8E21C; }   /* vàng – sáng, nên dùng text đen */
.rating-4 { background: #4CAF50; }               /* xanh lá */
.rating-3 { background: #2196F3; }               /* xanh dương */
.rating-2 { background: #FF9800; }               /* cam */
.rating-1 { background: #F44336; }   
</style>

<div class="col-md-12">
  <h2>Quản lý bình luận sản phẩm</h2>

  <!-- Thanh tìm kiếm -->
  <div class="search-bar">
    <form method="get" action="index.php">
      <input type="hidden" name="controller" value="comments">
      <input type="hidden" name="action" value="index">
      <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Nhập tên sản phẩm hoặc khách hàng..." />
      <button type="submit" class="icon-btn" title="Tìm kiếm">
        <i class="fas fa-search"></i>
      </button>
      <a href="index.php?controller=comments" class="icon-btn" title="Làm mới">
        <i class="fas fa-rotate-right"></i>
      </a>
    </form>
  </div>

  <!-- Bảng bình luận -->
  <table class="table">
    <tr>
      <th style="width: 60px;">ID</th>
      <th style="width: 160px;">Sản phẩm</th>
      <th style="width: 160px;">Khách hàng</th>
      <th>Bình luận</th>
      <th style="width: 90px; text-align:center;">Đánh giá</th>
      <th style="width: 160px;">Thời gian</th>
      <th style="width: 160px;">Phản hồi Admin</th>
      <th style="width: 120px; text-align:center;">Thao tác</th>
    </tr>

    <?php if (!empty($data)): ?>
      <?php foreach ($data as $rows): ?>
        <tr>
          <td><?php echo $rows->id; ?></td>
          <td><?php echo htmlspecialchars($rows->product_name); ?></td>
          <td><?php echo htmlspecialchars($rows->customer_name); ?></td>
          <td><?php echo htmlspecialchars($rows->comment); ?></td>
          <td style="text-align:center;">
              <span class="rating-badge rating-<?php echo (int)$rows->rating; ?>">
                  <?php echo (int)$rows->rating; ?> ★
              </span>
          </td>
          <td><?php echo htmlspecialchars($rows->created_at); ?></td>
          <td style="text-align:center;">
            <form method="post" action="index.php?controller=comments&action=reply" style="margin:0;">
              <input type="hidden" name="id" value="<?php echo $rows->id; ?>">
              <textarea name="admin_reply" rows="2"><?php echo htmlspecialchars($rows->admin_reply ?: ''); ?></textarea>
            </form>
          </td>
          <td style="text-align:center;">
            <!-- Nút Xem chi tiết thêm mới -->
            <a href="index.php?controller=comments&action=detail&id=<?php echo $rows->id; ?>" 
              class="btn-icon btn-send" title="Xem chi tiết">
              <i class="fas fa-info-circle"></i>
            </a>
            <?php if ($rows->visible == 1): ?>
              <a href="index.php?controller=comments&action=hide&id=<?php echo $rows->id; ?>" 
                 class="btn-icon btn-hide" title="Ẩn bình luận" onclick="return confirm('Ẩn bình luận này?')">
                 <i class="fas fa-eye-slash"></i>
              </a>
            <?php else: ?>
              <a href="index.php?controller=comments&action=show&id=<?php echo $rows->id; ?>" 
                 class="btn-icon btn-show" title="Hiển thị lại bình luận" onclick="return confirm('Hiển thị lại bình luận này?')">
                 <i class="fas fa-eye"></i>
              </a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="8" style="text-align:center; color:var(--muted);">Không tìm thấy bình luận nào.</td>
      </tr>
    <?php endif; ?>
  </table>

  <!-- Phân trang -->
  <ul class="pagination">
    <li class="disabled"><a href="#">Trang</a></li>
    <?php
    $currentPage = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
    for ($i = 1; $i <= $numPage; $i++):
      $active = ($i == $currentPage) ? "active" : "";
    ?>
      <li class="<?php echo $active; ?>">
        <a href="index.php?controller=comments&page=<?php echo $i; ?>&key=<?php echo urlencode($key); ?>">
          <?php echo $i; ?>
        </a>
      </li>
    <?php endfor; ?>
  </ul>
</div>

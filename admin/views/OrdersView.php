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
    --success: #16A34A;
    --info: #0EA5E9;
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

  .btn-detail {
    background: var(--success);
  }

  .btn-detail:hover {
    background: #15803D;
  }

  .btn-delivery {
    background: var(--info);
  }

  .btn-delivery:hover {
    background: #0284C7;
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
  <h2>Danh sách đơn hàng</h2>

  <div class="search-bar">
    <form method="get" action="index.php">
      <input type="hidden" name="controller" value="orders">
      <input type="hidden" name="action" value="index">
      <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Nhập tên khách hàng..." />

      <button type="submit" class="icon-btn" title="Tìm kiếm">
        <i class="fas fa-search"></i>
      </button>

      <a href="index.php?controller=orders" class="icon-btn" title="Làm mới">
        <i class="fas fa-rotate-right"></i>
      </a>
    </form>
  </div>

  <!-- Bảng đơn hàng -->
  <table class="table">
    <tr>
      <th style="width:120px;">Mã đơn hàng</th>
      <th>Tên khách hàng</th>
      <th style="width:150px;">Số điện thoại</th>
      <th style="width:140px;">Ngày đặt</th>
      <th style="width:200px;">Phương thức thanh toán</th>
      <th style="width:150px; text-align:center;">Trạng thái</th>
      <th style="width:220px; text-align:center;">Chức năng</th>
    </tr>

    <?php if (!empty($listRecord)): ?>
      <?php foreach ($listRecord as $rows): ?>
        <?php $customer = $this->modelGetCustomers($rows->customer_id); ?>
        <tr>
          <td><?php echo $rows->id; ?></td>
          <td><?php echo $customer->name; ?></td>
          <td><?php echo $customer->phone; ?></td>
          <td>
            <?php
            $date = Date_create($rows->create_at);
            echo Date_format($date, "d/m/Y");
            ?>
          </td>
          <td><?php echo $rows->payment_method; ?></td>
          <td style="text-align:center;">
            <?php echo $rows->status == 1 ? "<span class='yes'>Đã giao</span>" : "<span class='no'>Chưa giao</span>"; ?>
          </td>
          <td style="text-align:center;">
            <a href="index.php?controller=orders&action=detail&id=<?php echo $rows->id; ?>" class="action-btn btn-detail">Chi tiết</a>
            <?php if ($rows->status == 0): ?>
              <a href="index.php?controller=orders&action=delivery&id=<?php echo $rows->id; ?>" class="action-btn btn-delivery">Giao hàng</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="7" style="text-align:center; color:var(--muted);">Không tìm thấy đơn hàng nào.</td>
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
        <a href="index.php?controller=orders&page=<?php echo $i; ?>&key=<?php echo urlencode($key); ?>">
          <?php echo $i; ?>
        </a>
      </li>
    <?php endfor; ?>
  </ul>
</div>
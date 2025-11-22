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
    transform: translateY(-1px);
  }

  .icon-btn i {
    pointer-events: none;
  }

  /* Làm nút tìm kiếm màu vàng */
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

  /* Action buttons nhỏ gọn */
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

<?php
// Load layout
$this->layoutPath = "Layout.php";

// Lấy tham số phân trang
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;

// Load FlashSalesModel để có thể dùng hàm getSlot()
// Giả định FlashSalesController đã kế thừa Controller và FlashSalesModel
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="col-md-12">
    <h2>Danh Sách Flash Sales</h2>

    <div class="search-bar" style="justify-content: flex-end;">
        <a href="index.php?controller=flashsales&action=create" class="btn-primary">
            <i class="fas fa-plus"></i> Thêm Flash Sale
        </a>
    </div>

    <table class="table">
        <tr>
            <th style="width: 100px; text-align:center;">Ảnh</th>
            <th>Tên Sản Phẩm</th>
            <th style="width: 120px; text-align:center;">Ngày</th>
            <th style="width: 140px; text-align:center;">Khung Giờ</th>
            <th style="width: 120px; text-align:center;">Giá Flash</th>
            <th style="width: 100px; text-align:center;">SL Giới Hạn</th>
            <th style="width: 100px; text-align:center;">SL Đã Bán</th>
            <th style="width: 120px; text-align:center;">Chức năng</th>
        </tr>
        
        <?php if (!empty($data)): ?>
            <?php foreach ($data as $rows): ?>
                <?php 
                    // Lấy thông tin Slot Time dựa trên slot_id
                    // Hàm getSlot() phải được định nghĩa trong FlashSalesModel và được trait sử dụng
                    $slot = $this->getSlot($rows->slot_id); 
                    $slotTime = $slot ? "{$slot->start_time} - {$slot->end_time}" : "N/A";

                    // Định dạng giá
                    $flashPrice = number_format($rows->flash_price) . '₫';
                    
                    // Tính phần trăm đã bán (để hiển thị trực quan)
                    $percentSold = ($rows->qty_limit > 0) 
                                 ? round(($rows->qty_sold / $rows->qty_limit) * 100) 
                                 : 0;
                ?>
                <tr>
                    <td style="text-align:center;">
                        <?php if (!empty($rows->photo) && file_exists("../assets/upload/products/" . $rows->photo)): ?>
                            <img src="../assets/upload/products/<?php echo $rows->photo; ?>" style="width: 70px; height: 70px; object-fit: cover;">
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($rows->name); ?></td>
                    <td style="text-align:center;"><?php echo date("d-m-Y", strtotime($rows->date)); ?></td>
                    <td style="text-align:center; font-weight: 600; color: #EAB308;"><?php echo $slotTime; ?></td>
                    <td style="text-align:center; color: var(--delete); font-weight: 700;"><?php echo $flashPrice; ?></td>
                    <td style="text-align:center;"><?php echo number_format($rows->qty_limit); ?></td>
                    <td style="text-align:center;">
                        <?php echo number_format($rows->qty_sold); ?>
                        <br>
                        <small style="color: var(--muted);"><?php echo $percentSold; ?>% sold</small>
                    </td>
                    <td style="text-align:center;">
                        <a href="index.php?controller=flashsales&action=update&id=<?php echo $rows->id; ?>" 
                            class="action-btn btn-edit" title="Chỉnh sửa">
                            <i class="fas fa-pen"></i>
                        </a>
                        <a href="index.php?controller=flashsales&action=delete&id=<?php echo $rows->id; ?>" 
                            class="action-btn btn-delete" title="Xóa" 
                            onclick="return window.confirm('Bạn có chắc muốn xóa Flash Sale Item này?');">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align:center; color:var(--muted); padding: 20px;">
                    <i class="fas fa-info-circle"></i> Chưa có Flash Sale Item nào được thiết lập.
                </td>
            </tr>
        <?php endif; ?>
    </table>

    <ul class="pagination">
        <li class="disabled"><a href="#">Trang</a></li>
        <?php
        for ($i = 1; $i <= $numPage; $i++):
            $active = ($i == $page) ? "active" : "";
        ?>
            <li class="<?php echo $active; ?>">
                <a href="index.php?controller=flashsales&page=<?php echo $i; ?>">
                    <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>
    </ul>
</div>
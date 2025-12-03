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

  .order-status-tabs {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 25px;
    align-items: center;
  }

  .tab-item {
    display: flex;
    align-items: center;
    gap: 6px;
    color: var(--text);
    font-weight: 600;
    font-size: 15px;
    background: var(--surface);
    border: 1px solid var(--border);
    padding: 8px 14px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    transition: var(--transition);
  }

  .tab-item .count {
    background: var(--bg);
    color: var(--muted);
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
  }

  .tab-item:hover {
    background: var(--primary);
    color: #111;
    transform: translateY(-1px);
  }

  .tab-item.active {
    background: var(--primary);
    color: #111;
    border-color: var(--primary);
  }

  /* Căn giữa và đều dữ liệu bảng */
  .table th,
  .table td {
    text-align: center;
    color: var(--text);
    font-weight: 500;
  }

  /* Căn phải riêng cho cột giảm giá và tổng tiền */
  .table th.discount-col,
  .table td.discount-col,
  .table th.total-col,
  .table td.total-col {
    text-align: right !important;
    font-family: "Inter", sans-serif;
  }

  /* Header đậm và rõ hơn */
  .table th {
    font-weight: 700;
    color: #000;
    background: var(--primary);
  }

  /* Dữ liệu rõ ràng hơn */
  .table td {
    color: #111;
  }

  /* Dấu đơn vị tiền nhỏ gọn */
  .money {
    color: #555;
    font-size: 14px;
    margin-left: 2px;
  }



  <style>

  /* Làm đẹp ô chọn trạng thái */
  .status-select {
    width: 130px;
    padding: 6px 10px;
    border: 1.5px solid #ccc;
    border-radius: 6px;
    background-color: #fff;
    font-family: 'Inter', sans-serif;

    font-size: 14px;
    color: #333;
    appearance: none;
    /* ẩn style mặc định của trình duyệt */
    background-image: url("data:image/svg+xml,%3Csvg fill='black' height='12' viewBox='0 0 24 24' width='12' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 12px;
    cursor: pointer;
  }

  /* Hiệu ứng hover/focus */
  .status-select:hover {
    border-color: #888;
  }

  .status-select:focus {
    border-color: #c91414;
    outline: none;
    box-shadow: 0 0 4px rgba(201, 20, 20, 0.3);
  }

  .status-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    position: relative;
  }

  .order-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 1px;
    font-weight: 700;
    /* ✅ chữ đậm hơn */
    text-align: center;
    line-height: 1;
    white-space: nowrap;
    letter-spacing: 0.3px;
  }

  /* Dữ liệu trong cột Tổng tiền */
  .table td.total-col {
    color: #d32f2f;
    /* đỏ sậm, bạn có thể đổi sang #1976d2 nếu muốn xanh dương */
    font-weight: 700;
  }

  /* Dữ liệu trong cột Giảm giá (nếu muốn nhấn mạnh nhẹ) */
  .table td.discount-col {
    color: #2e7d32;
    /* xanh lá đậm */
    font-weight: 600;
  }

  /* màu cho từng trạng thái */
  /* ===============================
   🎨 MÀU TRẠNG THÁI ĐƠN HÀNG CHUẨN
   =============================== */

  /* Chờ xác nhận – VÀNG */
  .order-status.pending {
    background: #fff8e1;
    color: #d68910;
    border: 1px solid #d68910;
  }

  .order-status.processing {
    background: #e3f2fd;
    color: #1976d2;
    border: 1px solid #1976d2;
  }

  .order-status.packing {
    background: #f3e5f5;
    color: #6a1b9a;
    border: 1px solid #6a1b9a;
  }

  .order-status.shipping {
    background: #e0f7fa;
    color: #00838f;
    border: 1px solid #00838f;
  }

  .order-status.completed {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #2e7d32;
  }

  .order-status.return_requested {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #c62828;
  }

  .order-status.returned {
    background: #fbe9e7;
    color: #b45309;
    border: 1px solid #b45309;
  }

  .order-status.canceled {
    background: #f3f4f6;
    color: #4b5563;
    border: 1px solid #4b5563;
  }

  /* Container ô trạng thái (dùng relative để cho dropdown absolute) */
  .status-wrapper {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 160px;
    /* đảm bảo cột rộng đều */
    padding: 6px 12px;
    /* khoảng trong ô */
    box-sizing: border-box;
    /* Không đặt min-height quá lớn — badge sẽ quyết định chiều cao */
  }

  /* Badge trạng thái */
  .order-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    text-align: center;
    line-height: 1;
    white-space: nowrap;
    /* đảm bảo badge không kéo dài dòng */
  }

  /* Đặt nút dropdown ở góc phải trong .status-wrapper,
   không làm thay đổi flow, nên khi ẩn badge vẫn ở giữa */
  .dropdown-toggle {
    position: absolute;
    right: -15px;
    top: 50%;
    transform: translateY(-50%);
    border: 1px solid #ccc;
    background: #fff;
    border-radius: 6px;
    padding: 4px 6px;
    cursor: pointer;
    font-size: 13px;
    line-height: 1;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
  }

  /* Khi dropdown không có (PHP không render), không còn phần tử absolute -> không ảnh hưởng */
  /* Dropdown menu vẫn nằm tuyệt đối, tránh đẩy layout */
  .dropdown-menu {
    display: none;
    /* controlled bằng JS */
    position: absolute;
    right: 8px;
    top: calc(100% + 8px);
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    z-index: 100;
    min-width: 160px;
  }


  .dropdown-menu .dropdown-item {
    padding: 0;
    margin: 0;
  }

  .dropdown-menu button {
    width: 100%;
    background: none;
    border: none;
    padding: 8px 12px;
    text-align: left;
    cursor: pointer;
    font-size: 14px;
  }

  .dropdown-menu button:hover {
    background: #f6f6f6;
  }

  .status-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 160px;
    min-height: 36px;
    box-sizing: border-box;
    padding: 6px 12px;
  }

  /* Khi KHÔNG có nút ▼ (ví dụ trạng thái "Thành công") */
  .status-wrapper.no-dropdown {
    padding-right: 32px;
    /* chừa chỗ trống như có nút ▼ */
  }


  .btn-detail {
    color: #fff;
    background: #28a745;
    /* xanh lá chuẩn */
    border-radius: 6px;
    padding: 5px 6px;
    display: inline-block;
    transition: 0.2s;
  }

  .btn-detail:hover {
    background: #218838;
    /* đậm hơn khi hover */
  }

  .btn-detail i {
    font-size: 12px;
  }

  .table tr:nth-child(even) {
    background-color: #f2f2f2;
    /* xám nhạt */
  }

  .table tr:nth-child(odd) {
    background-color: #ffffff;
    /* trắng */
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
  <!-- Tabs lọc trạng thái -->
  <div class="order-status-tabs">
    <?php
    $labels = [
      "all" => "Tất cả",
      "pending" => "Chờ xác nhận",
      "processing" => "Đã xác nhận",
      "packing" => "Đang đóng gói",
      "shipping" => "Vận chuyển",
      "completed" => "Thành công",
      "canceled" => "Đã hủy",
      "returned" => "Hoàn hàng",
      "return_requested" => "Yêu cầu hoàn hàng"
    ];
    foreach ($labels as $key => $label):
    ?>
      <a href="index.php?controller=orders&status=<?php echo $key; ?>"

        class="tab-item <?php echo ($status == $key) ? 'active' : ''; ?>">
        <?php echo $label; ?>
        <span class="count"><?php echo $statusCounts[$key] ?? 0; ?></span>
      </a>
    <?php endforeach; ?>
  </div>


  <!-- Bảng đơn hàng -->
  <table class="table">
    <tr>
      <th style="width:120px;">Mã đơn hàng</th>
      <th>Tên khách hàng</th>
      <th style="width:140px;">Ngày đặt</th>
      <th class="discount-col" style="width:120px;">Giảm giá(%)</th>
      <th class="total-col" style="width:150px;">Tổng tiền(VND)</th>
      <th style="width:200px;">Phương thức thanh toán</th>
      <th style="width:150px;">Trạng thái</th>
      <th style="width:200px;">Hành động</th>
    </tr>

    <?php foreach ($listRecord as $rows): ?>
      <?php $customer = $this->modelGetCustomers($rows->customer_id); ?>
      <tr>
        <td><?php echo $rows->id; ?></td>
        <td><?php echo htmlspecialchars($customer->name); ?></td>
        <td><?php echo date("d/m/Y", strtotime($rows->create_at)); ?></td>
        <td class="discount-col">
          <?php echo isset($rows->discount_percent) ? $rows->discount_percent . '' : '0'; ?>
        </td>


        <td class="total-col">
          <?php echo number_format($rows->total_price ?? 0, 0, ',', '.'); ?>
          <span class="money"></span>
        </td>
        <td><?php echo htmlspecialchars($rows->payment_method); ?></td>
        <td>
          <div class="status-wrapper">
            <?php
            // Nếu đơn có yêu cầu hoàn hàng → ép status hiển thị thành return_requested
            $displayStatus = $rows->status;

            if (!empty($rows->return_status)) {
              if ($rows->return_status == 'pending') {
                $displayStatus = 'return_requested';
              } elseif ($rows->return_status == 'approved') {
                $displayStatus = 'returned'; // sau khi admin duyệt hoàn hàng
              }
            }

            $statuses = [
              'pending'           => 'Chờ xác nhận',
              'processing'        => 'Đã xác nhận',
              'packing'           => 'Đang đóng gói',
              'shipping'          => 'Đang giao',
              'canceled'          => 'Đã hủy',
              'completed'         => 'Đã giao',
              'return_requested'  => 'Yêu cầu hoàn hàng',
              'returned'          => 'Hoàn hàng'
            ];
            ?>
            <span class="order-status <?php echo $displayStatus; ?>">
              <?php echo $statuses[$displayStatus] ?? 'Không rõ'; ?>
            </span>


            <?php
            $editableStatuses = ['pending', 'processing', 'packing', 'shipping'];
            $nextStatuses = ['pending', 'processing', 'packing', 'shipping', 'completed']; // trạng thái có thể chuyển tới

            if (in_array($rows->status, $editableStatuses)):
            ?>
              <button type="button" class="dropdown-toggle">▼</button>
              <div class="dropdown-menu">
                <?php foreach ($statuses as $key => $label): ?>
                  <?php if ($rows->status != $key && in_array($key, $nextStatuses)): ?>
                    <form method="post" action="index.php?controller=orders&action=updateStatus" class="dropdown-item">
                      <input type="hidden" name="id" value="<?php echo $rows->id; ?>">
                      <input type="hidden" name="status" value="<?php echo $key; ?>">
                      <button type="submit"><?php echo $label; ?></button>
                    </form>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

          </div>
        </td>

        <td>
          <a href="index.php?controller=orders&action=detail&id=<?php echo $rows->id; ?>"
            class="action-btn btn-detail" title="Xem chi tiết">
            <i class="fa-solid fa-eye"></i>
          </a>
        </td>



      </tr>
    <?php endforeach; ?>
  </table>



  <!-- Pagination -->
  <ul class="pagination">
    <li class="disabled"><a href="#">Trang</a></li>
    <?php
    $currentPage = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
    for ($i = 1; $i <= $numPage; $i++):
      $active = ($i == $currentPage) ? "active" : "";
      // chỉ thêm key nếu có thực sự nhập tìm kiếm
      $keyParam = isset($_GET['key']) && $_GET['key'] != '' ? '&key=' . urlencode($_GET['key']) : '';
    ?>
      <li class="<?php echo $active; ?>">
        <a href="index.php?controller=orders&page=<?php echo $i; ?>&status=<?php echo $status . $keyParam; ?>">
          <?php echo $i; ?>
        </a>
      </li>
    <?php endfor; ?>
  </ul>

</div>
<script>
  document.addEventListener('click', function(e) {
    // đóng tất cả khi click ngoài
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
      menu.style.display = 'none';
    });

    // nếu click nút ▼ thì mở dropdown
    if (e.target.classList.contains('dropdown-toggle')) {
      e.stopPropagation();
      const menu = e.target.nextElementSibling;
      menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    }
  });
</script>
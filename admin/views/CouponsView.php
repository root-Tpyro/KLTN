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

    /* Nút tìm kiếm màu vàng */
    .search-bar button.icon-btn {
        background: var(--primary);
        color: #111;
        border-color: var(--primary);
    }

    .search-bar button.icon-btn:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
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
        text-align: center;
        font-weight: 700;
    }

    .table td {
        padding: 14px 10px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
        text-align: center;
        font-size: 15px;
    }

    .table tr:hover {
        background: #FFFDE7;
    }

    /* Lượt sử dụng + thời gian */
    .remaining {
        font-weight: 600;
        color: #374151;
    }

    .date-range {
        color: #555;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .date-range i {
        color: #888;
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
</style>

<div class="col-md-12">
    <h2>Quản lý mã giảm giá</h2>

    <!-- Thanh tìm kiếm -->
    <div class="search-bar">
        <form method="get" action="index.php">
            <input type="hidden" name="controller" value="coupons">
            <input type="hidden" name="action" value="index">
            <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Nhập mã giảm giá..." />
            <button type="submit" class="icon-btn" title="Tìm kiếm">
                <i class="fas fa-search"></i>
            </button>
            <a href="index.php?controller=coupons" class="icon-btn" title="Làm mới">
                <i class="fas fa-rotate-right"></i>
            </a>
        </form>
        <a href="index.php?controller=coupons&action=create" class="btn-primary" style="margin-left:auto;">
            + Thêm mã giảm giá
        </a>
    </div>

    <!-- Bảng mã giảm giá -->
    <table class="table">
        <tr>
            <th>STT</th>
            <th>Mã</th>
            <th>Giảm (%)</th>
            <th>Số lượng còn lại</th>
            <th>Thời gian hiệu lực</th>
            <th>Trạng thái</th>
            <th style="width: 180px;">Hành động</th>
        </tr>

        <?php if (!empty($data)): ?>
            <?php $stt = 0;
            foreach ($data as $row): $stt++; ?>
                <tr>
                    <td><?php echo $stt; ?></td>
                    <td><strong><?php echo htmlspecialchars($row->code); ?></strong></td>
                    <td><?php echo isset($row->discount_percent) ? $row->discount_percent . "%" : "—"; ?></td>

                    <!-- Số lượng còn lại -->
                    <td class="remaining">
                        <?php
                        if (isset($row->total_uses) && isset($row->used_count)) {
                            $remaining = max(0, $row->total_uses - $row->used_count);
                            echo ($remaining > 0)
                                ? $remaining . " lượt sử dụng"
                                : "<span style='color:red;font-weight:600;'>Hết lượt</span>";
                        } else {
                            echo "—";
                        }
                        ?>
                    </td>

                    <!-- Thời gian hiệu lực -->
                    <td>
                        <div class="date-range">
                            <i class="fa-regular fa-calendar-days"></i>
                            <?php
                            if (!empty($row->start_at) && !empty($row->end_at)) {
                                echo date("d/m/Y", strtotime($row->start_at)) .
                                    " ~ " .
                                    date("d/m/Y", strtotime($row->end_at));
                            } elseif (!empty($row->end_at)) {
                                echo "Đến " . date("d/m/Y", strtotime($row->end_at));
                            } else {
                                echo "—";
                            }
                            ?>
                        </div>
                    </td>

                    <!-- Trạng thái -->
                    <td>
                        <?php
                        if (isset($row->active) && $row->active == 1) {
                            // Hoạt động
                            echo '<i class="fa-solid fa-circle-check" style="color:#28a745; font-size:18px;" title="Hoạt động"></i>';
                        } else {
                            // Ngưng hoạt động
                            echo '<i class="fa-solid fa-circle-xmark" style="color:#dc3545; font-size:18px;" title="Ngưng hoạt động"></i>';
                        }
                        ?>
                    </td>



                    <!-- Hành động -->
                    <td>
                        <a href="index.php?controller=coupons&action=update&id=<?php echo $row->id; ?>" class="action-btn btn-edit">Sửa</a>
                        <a href="index.php?controller=coupons&action=delete&id=<?php echo $row->id; ?>" class="action-btn btn-delete" onclick="return confirm('Xóa mã này?');">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align:center; color:var(--muted);">Không tìm thấy mã giảm giá nào.</td>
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
                <a href="index.php?controller=coupons&page=<?php echo $i; ?>&key=<?php echo urlencode($key); ?>">
                    <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>
    </ul>
</div>
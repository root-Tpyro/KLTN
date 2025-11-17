<?php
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

    /* Buttons */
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

    .badge-count {
        display: inline-block;
        background: #10B981;
        color: #fff;
        font-weight: 600;
        border-radius: 50px;
        padding: 4px 10px;
        font-size: 13px;
        min-width: 30px;
        text-align: center;
    }
</style>
<div class="col-md-12">
    <h2>Quản lý vai trò</h2>

    <div class="search-bar">
        <form method="get" action="index.php">
            <input type="hidden" name="controller" value="roles">
            <input type="hidden" name="action" value="index">
            <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" placeholder="Nhập tên vai trò...">
            <button type="submit" class="icon-btn" title="Tìm kiếm">
                <i class="fas fa-search"></i>
            </button>
            <a href="index.php?controller=roles" class="icon-btn" title="Làm mới">
                <i class="fas fa-rotate-right"></i>
            </a>
        </form>

        <a href="index.php?controller=roles&action=create" class="btn-primary" style="margin-left:auto;">
            <i class="fas fa-plus"></i> Thêm vai trò
        </a>
    </div>

    <?php if (!empty($roles)): ?>
        <table class="table">
            <tr>
                <th width="60" class="text-center">ID</th>
                <th width="180">Tên vai trò</th>
                <th>Mô tả</th>
                <th width="140" class="text-center">Ngày tạo</th>
                <th width="140" class="text-center">Cập nhật</th>
                <th width="100" class="text-center">Trạng thái</th>
                <th width="100" class="text-center">Quyền</th>
                <th width="100" class="text-center">Người dùng</th>
                <th width="180" class="text-center">Hành động</th>
            </tr>

            <?php foreach ($roles as $role): ?>
                <tr>
                    <td class="text-center"><?php echo $role->id; ?></td>
                    <td><?php echo htmlspecialchars($role->name); ?></td>
                    <td><?php echo htmlspecialchars($role->description ?? '—'); ?></td>
                    <td class="text-center"><?php echo $role->created_at ?? '—'; ?></td>
                    <td class="text-center"><?php echo $role->updated_at ?? '—'; ?></td>
                    <td class="text-center">
                        <span style="display:inline-block; padding:4px 10px; border-radius:50px; font-size:13px; color:#fff; background:<?= ($role->status ?? 'Active') == 'Active' ? '#10B981' : '#EF4444' ?>;">
                            <?= $role->status ?? 'Active' ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge-count">
                            <?php echo isset($role->permission_count) ? $role->permission_count : 0; ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge-count" style="background:#3B82F6;">
                            <?php echo isset($role->user_count) ? $role->user_count : 0; ?>
                        </span>
                    </td>
                    <td style="text-align:center;">
                        <a href="index.php?controller=roles&action=permissions&id=<?php echo $role->id; ?>"
                            class="action-btn" style="background:#10B981;" title="Phân quyền">
                            <i class="fas fa-lock"></i>
                        </a>
                        <a href="index.php?controller=roles&action=edit&id=<?php echo $role->id; ?>"
                            class="action-btn btn-edit" title="Chỉnh sửa">
                            <i class="fas fa-pen"></i>
                        </a>
                        <a href="index.php?controller=roles&action=delete&id=<?php echo $role->id; ?>"
                            class="action-btn btn-delete" title="Xóa"
                            onclick="return window.confirm('Bạn có chắc muốn xóa vai trò này không?');">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>
        </table>

    <?php else: ?>
        <div style="padding:20px; background:#fff; border-radius:var(--radius); box-shadow:var(--shadow); color:var(--muted); text-align:center;">
            Không tìm thấy vai trò nào.
        </div>
    <?php endif; ?>
</div>
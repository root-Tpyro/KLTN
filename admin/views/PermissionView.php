<?php
$this->layoutPath = "Layout.php";
?>

<style>
    /* ---------- SEARCH BOX ---------- */
    .search-box {
        margin-bottom: 25px;
        display: flex;
        justify-content: center;
    }

    .search-input {
        width: 350px;
        padding: 10px 15px;
        font-size: 15px;
        border: 1px solid #d0d7de;
        border-radius: 8px;
        outline: none;
        transition: 0.25s;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .search-input:focus {
        border-color: #007bff;
        box-shadow: 0 3px 10px rgba(0, 123, 255, 0.15);
    }

    /* ---------- GROUP WRAPPER ---------- */
    .permission-group {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        border: 1px solid #f1f1f1;
        transition: 0.2s;
    }

    .permission-group:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    .permission-group h5 {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
        font-size: 17px;
    }

    /* ---------- CHILD PERMISSION ---------- */
    .permission-item {
        margin-left: 25px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 15px;
        color: #444;
        padding: 5px 8px;
        border-radius: 6px;
        transition: 0.15s;
    }

    .permission-item small {
        color: #777;
    }

    .permission-item:hover {
        background: rgba(0, 123, 255, 0.06);
        color: #007bff;
    }

    .permission-item:hover small {
        color: #007bff;
    }

    /* ---------- CHECKBOX ---------- */
    .permission-checkbox {
        transform: scale(1.1);
        accent-color: #007bff;
    }

    .group-toggle {
        transform: scale(1.25);
        accent-color: #2c3eaa;
        margin-right: 10px;
    }

    /* ---------- GRID 2 CỘT ---------- */
    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    /* --- Nút đẹp, màu xanh sáng, đặt bên phải --- */

    .btn-area {
        display: flex;
        justify-content: flex-end;
        /* nút nằm bên phải */
        gap: 10px;
        margin-top: 25px;
    }

    /* Nút lưu: xanh sáng pastel */
    .btn-primary {
        background: linear-gradient(135deg, #66b3ff, #4d9eff);
        /* xanh sáng */
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        color: #fff;
        box-shadow: 0 2px 8px rgba(77, 158, 255, 0.35);
        transition: 0.25s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #4d9eff, #3388ff);
        box-shadow: 0 4px 14px rgba(77, 158, 255, 0.45);
        transform: translateY(-1px);
    }

    /* Nút quay lại: xám sáng */
    .btn-secondary {
        padding: 10px 20px;
        border-radius: 10px;
        background: #f7f9fc;
        border: 1px solid #d0d7de;
        font-size: 15px;
        font-weight: 600;
        color: #333;
        transition: .25s ease;
    }

    .btn-secondary:hover {
        background: #eef2f7;
        transform: translateY(-1px);
    }
</style>

<div class="col-md-12">
    <h2 style="margin-bottom:25px; color:#007bff;">
        Phân quyền cho vai trò:
        <b><?php echo htmlspecialchars($role->name); ?></b>
    </h2>

    <!-- Ô tìm kiếm -->
    <div class="search-box" style="justify-content:flex-start;">
        <input type="text" id="searchPermission" class="search-input" placeholder="🔍 Tìm kiếm quyền...">
    </div>

    <form method="post" action="index.php?controller=roles&action=updatePermissions">
        <input type="hidden" name="role_id" value="<?php echo $role->id; ?>">

        <div class="grid-2">
            <?php
            $grouped = [];
            foreach ($permissions as $p) {
                $grouped[$p->group][] = $p;
            }

            foreach ($grouped as $groupName => $items):
            ?>
                <div class="permission-group">
                    <h5 class="permission-group-title">
                        <input type="checkbox" class="permission-checkbox group-toggle">
                        <?php echo htmlspecialchars($groupName); ?>
                    </h5>

                    <div class="permission-list">
                        <?php foreach ($items as $p): ?>
                            <label class="permission-item" data-search="<?php echo strtolower($p->name . ' ' . $p->code); ?>">
                                <input
                                    type="checkbox"
                                    class="permission-checkbox"
                                    name="permissions[]"
                                    value="<?php echo $p->id; ?>"
                                    <?php echo in_array($p->id, $rolePermissions) ? "checked" : ""; ?>>
                                <?php echo htmlspecialchars($p->name); ?>
                                <small>(<?php echo htmlspecialchars($p->code); ?>)</small>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="btn-area">
            <button type="submit" class="btn btn-primary">💾 Lưu phân quyền</button>
            <a href="index.php?controller=roles" class="btn btn-secondary">⬅ Quay lại</a>
        </div>

    </form>
</div>

<script>
    // Check all
    document.querySelectorAll('.group-toggle').forEach(groupCheckbox => {
        groupCheckbox.addEventListener('change', function() {
            const group = this.closest('.permission-group');
            group.querySelectorAll('input[type=checkbox]:not(.group-toggle)').forEach(cb => {
                cb.checked = this.checked;
            });
        });
    });

    // Tìm kiếm realtime
    document.getElementById("searchPermission").addEventListener("input", function() {
        const keyword = this.value.toLowerCase().trim();

        document.querySelectorAll(".permission-item").forEach(item => {
            const text = item.getAttribute("data-search");

            if (text.includes(keyword)) {
                item.style.display = "flex";
            } else {
                item.style.display = "none";
            }
        });
    });
</script>
<?php
$this->layoutPath = "Layout.php";
?>

<style>
    .permission-group {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    .permission-group h5 {
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
    }

    .permission-item {
        margin-left: 25px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .permission-item small {
        color: #999;
    }

    .permission-checkbox {
        transform: scale(1.1);
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .permission-group-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
    }

    .permission-checkbox {
        transform: scale(1.1);
        accent-color: #007bff;
        /* xanh dương */
    }

    /* Ô tích ở đầu nhóm (group-toggle) */
    .group-toggle {
        transform: scale(1.3);
        /* to hơn một chút */
        accent-color: #2c3eaa;
        /* xanh đậm hơn */
        margin-right: 6px;
    }

    /* Các quyền con nhỏ hơn một chút và nhạt màu hơn */
    /* Checkbox của các quyền con */
    .permission-item .permission-checkbox {
        transform: scale(1.05);
        accent-color: #007bff;
        /* xanh dương */
    }

    /* Khi hover vào quyền con, chữ cũng xanh nhẹ */
    .permission-item:hover label,
    .permission-item:hover small {
        color: #007bff;
    }


    .group-icon {
        width: 16px;
        height: 16px;
        background-color: #2c3eaa;
        /* xanh đậm */
        border-radius: 3px;
        display: inline-block;
        position: relative;
    }

    .group-icon::before {
        content: '';
        position: absolute;
        top: 4px;
        left: 4px;
        width: 8px;
        height: 8px;
        background-color: #fff;
        border-radius: 1px;
    }
</style>

<div class="col-md-12">
    <h2 style="margin-bottom:25px; color:#007bff;">
        Phân quyền cho vai trò:
        <b><?php echo htmlspecialchars($role->name); ?></b>
    </h2>


    <form method="post" action="index.php?controller=roles&action=updatePermissions">
        <input type="hidden" name="role_id" value="<?php echo $role->id; ?>">

        <div class="grid-2">
            <?php
            // gom nhóm quyền theo cột group
            $grouped = [];
            foreach ($permissions as $p) {
                $grouped[$p->group][] = $p;
            }

            foreach ($grouped as $groupName => $items):
            ?>
                <div class="permission-group">
                    <h5 class="permission-group-title">
                        <input type="checkbox" class="permission-checkbox group-toggle" style="margin-right:8px;">
                        <?php echo htmlspecialchars($groupName); ?>
                    </h5>


                    <div>
                        <?php foreach ($items as $p): ?>
                            <label class="permission-item">
                                <input type="checkbox" class="permission-checkbox" name="permissions[]"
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

        <div style="margin-top:25px;">
            <button type="submit" class="btn btn-primary">💾 Lưu phân quyền</button>
            <a href="index.php?controller=roles" class="btn btn-secondary">⬅ Quay lại</a>
        </div>
    </form>
</div>

<script>
    // Tích chọn toàn bộ quyền trong 1 nhóm
    document.querySelectorAll('.group-toggle').forEach(groupCheckbox => {
        groupCheckbox.addEventListener('change', function() {
            const group = this.closest('.permission-group');
            group.querySelectorAll('input[type=checkbox]:not(.group-toggle)').forEach(cb => {
                cb.checked = this.checked;
            });
        });
    });
</script>
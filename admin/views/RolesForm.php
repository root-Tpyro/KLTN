<?php
$this->layoutPath = "Layout.php";
?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #F8E21C;
        --primary-hover: #e0cb12;
        --danger: #ef4444;
        --danger-hover: #dc2626;
        --bg: #F9FAFB;
        --surface: #FFFFFF;
        --border: #E5E7EB;
        --text: #1E293B;
        --muted: #6B7280;
        --radius: 12px;
        --shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        --transition: all 0.25s ease;
    }

    body {
        font-family: "Quicksand", sans-serif;
        background: var(--bg);
        color: var(--text);
    }

    /* Panel container */
    .panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: var(--transition);
        margin-top: 20px;
    }

    .panel:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }

    /* Panel header */
    .panel-heading {
        background: var(--primary);
        color: #111;
        font-weight: 700;
        padding: 14px 20px;
        font-size: 18px;
        border-bottom: 1px solid var(--border);
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .panel-heading i {
        font-size: 18px;
    }

    /* Panel body */
    .panel-body {
        padding: 24px;
    }

    /* Form elements */
    .form-control,
    select,
    textarea,
    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background: var(--surface);
        color: var(--text);
        transition: var(--transition);
        font-size: 15px;
    }

    .form-control:focus,
    select:focus,
    textarea:focus,
    input[type="text"]:focus,
    input[type="number"]:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(248, 226, 28, 0.3);
        transform: scale(1.01);
    }

    /* Label columns */
    .row .col-md-2 {
        font-weight: 600;
        color: var(--text);
        display: flex;
        align-items: center;
    }

    /* Buttons */
    .btn-primary,
    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: var(--radius);
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: var(--transition);
        height: 42px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .btn-primary {
        background: var(--primary);
        color: #111;
        border: none;
    }

    .btn-primary:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
    }

    .btn-back {
        background: var(--danger);
        color: #fff;
    }

    .btn-back:hover {
        background: var(--danger-hover);
        transform: translateY(-1px);
    }

    /* Checkbox */
    input[type="checkbox"] {
        accent-color: var(--primary);
        transform: scale(1.2);
        cursor: pointer;
    }

    /* Row spacing */
    .row {
        margin-bottom: 18px;
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
        .row {
            flex-direction: column;
        }

        .col-md-2,
        .col-md-10 {
            width: 100%;
        }

        .btn-group {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
</style>
<div class="col-md-12">
    <div class="panel">
        <div class="panel-heading"><i class="fa fa-user-shield"></i> Thêm / Sửa Vai Trò</div>
        <div class="panel-body">
            <form method="post" action="<?php echo $action; ?>">

                <!-- Tên vai trò -->
                <div class="row">
                    <div class="col-md-2" style="padding-bottom: 5px;">Tên vai trò</div>
                    <div class="col-md-10">
                        <input type="text"
                            value="<?php echo isset($record->name) ? htmlspecialchars($record->name) : ''; ?>"
                            name="name"
                            class="form-control"
                            placeholder="Nhập tên vai trò..."
                            required>
                    </div>
                </div>

                <!-- Mô tả vai trò -->
                <div class="row">
                    <div class="col-md-2" style="padding-bottom: 5px;">Mô tả</div>
                    <div class="col-md-10">
                        <textarea name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Nhập mô tả "><?php echo isset($record->description) ? htmlspecialchars($record->description) : ''; ?></textarea>
                    </div>
                </div>

                <!-- Trạng thái -->
                <div class="row">
                    <div class="col-md-2" style="padding-bottom: 5px;">Trạng thái</div>
                    <div class="col-md-10">
                        <?php $status = isset($record->status) ? $record->status : 'Active'; ?>
                        <select name="status" class="form-control">
                            <option value="Active" <?php echo $status == 'Active' ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo $status == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="row" style="margin-top:25px;">
                    <div class="col-md-2"></div>
                    <div class="col-md-10">
                        <div class="btn-group">
                            <a href="index.php?controller=roles" class="btn-back">
                                <i class="fa-solid fa-arrow-left"></i> Quay lại
                            </a>
                            <button type="submit" class="btn-primary">
                                <i class="fa fa-save"></i> Lưu vai trò
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<?php
// Load layout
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

    .panel-body {
        padding: 24px;
    }

    .form-control,
    input[type="text"],
    input[type="number"],
    input[type="date"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background: var(--surface);
        color: var(--text);
        transition: var(--transition);
        font-size: 15px;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(248, 226, 28, 0.3);
        transform: scale(1.01);
    }

    .row .col-md-2 {
        font-weight: 600;
        color: var(--text);
        display: flex;
        align-items: center;
    }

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

    .row {
        margin-bottom: 18px;
    }

    @media (max-width: 768px) {
        .row {
            flex-direction: column;
        }

        .col-md-2,
        .col-md-10 {
            width: 100%;
        }
    }
</style>

<div class="col-md-12">
    <div class="panel">
        <div class="panel-heading"><i class="fa fa-ticket"></i> Thêm / Sửa Mã Giảm Giá</div>
        <div class="panel-body">
            <form method="post" action="<?php echo $action; ?>">

                <!-- Mã giảm giá -->
                <div class="row">
                    <div class="col-md-2">Mã giảm giá</div>
                    <div class="col-md-10">
                        <input type="text"
                            name="code"
                            value="<?php echo isset($record->code) ? $record->code : ''; ?>"
                            class="form-control"
                            placeholder="Nhập mã giảm giá..."
                            required>
                    </div>
                </div>

                <!-- Giảm phần trăm -->
                <div class="row">
                    <div class="col-md-2">Giảm (%)</div>
                    <div class="col-md-10">
                        <input type="number"
                            name="discount_percent"
                            min="1" max="100"
                            value="<?php echo isset($record->discount_percent) ? $record->discount_percent : ''; ?>"
                            class="form-control"
                            placeholder="Nhập phần trăm giảm (1–100)..."
                            required>
                    </div>
                </div>

                <!-- Ngày bắt đầu -->
                <!-- Ngày bắt đầu (hiển thị cả thêm và sửa) -->
                <!-- Ngày bắt đầu -->
                <div class="row">
                    <div class="col-md-2">Ngày bắt đầu</div>
                    <div class="col-md-10">
                        <input type="date"
                            name="start_at"
                            class="form-control"
                            required
                            value="<?php
                                    // Nếu có ngày trong DB (khi sửa)
                                    if (isset($record->start_at) && !empty($record->start_at)) {
                                        echo date('Y-m-d', strtotime($record->start_at));
                                    } else {
                                        // Nếu thêm mới -> mặc định hôm nay, nhưng vẫn chỉnh được
                                        echo date('Y-m-d');
                                    }
                                    ?>">
                    </div>
                </div>




                <!-- Ngày hết hạn -->
                <div class="row">
                    <div class="col-md-2">Ngày hết hạn</div>
                    <div class="col-md-10">
                        <input type="date"
                            name="end_at"
                            value="<?php echo isset($record->end_at) ? date('Y-m-d', strtotime($record->end_at)) : ''; ?>"
                            class="form-control"
                            required>
                    </div>
                </div>

                <!-- Tổng lượt sử dụng -->
                <div class="row">
                    <div class="col-md-2">Tổng lượt sử dụng</div>
                    <div class="col-md-10">
                        <input type="number"
                            name="total_uses"
                            min="1"
                            value="<?php echo isset($record->total_uses) ? $record->total_uses : 100; ?>"
                            class="form-control"
                            placeholder="Nhập tổng số lượt được phép sử dụng..."
                            required>
                    </div>
                </div>

                <!-- Đã sử dụng -->
                <?php if (isset($record->id)) : ?>
                    <!-- Đã sử dụng -->
                    <div class="row">
                        <div class="col-md-2">Đã sử dụng</div>
                        <div class="col-md-10">
                            <input type="number"
                                name="used_count"
                                min="0"
                                value="<?php echo isset($record->used_count) ? $record->used_count : 0; ?>"
                                class="form-control"
                                readonly>
                        </div>
                    </div>
                <?php endif; ?>



                <!-- Trạng thái -->
                <div class="row">
                    <div class="col-md-2">Trạng thái</div>
                    <div class="col-md-10">
                        <select name="active" class="form-control">
                            <option value="1" <?php echo (isset($record->active) && $record->active == 1) ? 'selected' : ''; ?>>
                                Hoạt động
                            </option>
                            <option value="0" <?php echo (isset($record->active) && $record->active == 0) ? 'selected' : ''; ?>>
                                Ngưng hoạt động
                            </option>
                        </select>
                    </div>
                </div>


                <!-- Nút hành động -->
                <div class="row" style="margin-top:25px;">
                    <div class="col-md-2"></div>
                    <div class="col-md-10" style="display:flex; align-items:center; gap:12px;">
                        <a href="javascript:history.back()" class="btn-back">
                            <i class="fa fa-arrow-left"></i> Quay lại
                        </a>
                        <button type="submit" class="btn-primary">
                            <i class="fa fa-save"></i> Lưu mã giảm giá
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>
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
  input[type="email"],
  input[type="password"],
  input[type="text"] {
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
  input[type="email"]:focus,
  input[type="password"]:focus,
  input[type="text"]:focus {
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

  /* Spacing */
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
  }
</style>
<div class="col-md-12">
  <div class="panel">
    <div class="panel-heading">
      <i class="fa fa-user"></i>
      <?php echo isset($record->id) ? 'Cập nhật người dùng' : 'Thêm người dùng mới'; ?>
    </div>

    <div class="panel-body">
      <form method="post" action="<?php echo $action; ?>">

        <!-- Họ và tên -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom:5px;">Họ và tên</div>
          <div class="col-md-10">
            <input type="text"
              name="name"
              class="form-control"
              placeholder="Nhập họ và tên người dùng..."
              value="<?php echo isset($record->name) ? htmlspecialchars($record->name) : ''; ?>"
              required>
          </div>
        </div>

        <!-- Email -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom:5px;">Email</div>
          <div class="col-md-10">
            <input type="email"
              name="email"
              class="form-control"
              placeholder="Nhập email người dùng..."
              value="<?php echo isset($record->email) ? htmlspecialchars($record->email) : ''; ?>"
              <?php echo isset($record->id) ? 'readonly' : ''; ?>
              required>
          </div>
        </div>

        <!-- Số điện thoại -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom:5px;">Số điện thoại</div>
          <div class="col-md-10">
            <input type="text"
              name="phone"
              class="form-control"
              placeholder="Nhập số điện thoại..."
              value="<?php echo isset($record->phone) ? htmlspecialchars($record->phone) : ''; ?>">
          </div>
        </div>

        <!-- Địa chỉ -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom:5px;">Địa chỉ</div>
          <div class="col-md-10">
            <input type="text"
              name="address"
              class="form-control"
              placeholder="Nhập địa chỉ người dùng..."
              value="<?php echo isset($record->address) ? htmlspecialchars($record->address) : ''; ?>">
          </div>
        </div>

        <!-- Giới tính -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom:5px;">Giới tính</div>
          <div class="col-md-10">
            <select name="gender" class="form-control">
              <option value="">-- Chọn giới tính --</option>
              <option value="male" <?php if (isset($record->gender) && $record->gender == 'male') echo 'selected'; ?>>Nam</option>
              <option value="female" <?php if (isset($record->gender) && $record->gender == 'female') echo 'selected'; ?>>Nữ</option>
              <option value="other" <?php if (isset($record->gender) && $record->gender == 'other') echo 'selected'; ?>>Khác</option>
            </select>

          </div>
        </div>

        <!-- Mật khẩu -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom:5px;">Mật khẩu</div>
          <div class="col-md-10">
            <input type="password"
              name="password"
              class="form-control"
              <?php if (isset($record->id)): ?>
              placeholder="Không nhập nếu không muốn đổi mật khẩu"
              <?php else: ?>
              required
              placeholder="Nhập mật khẩu người dùng..."
              <?php endif; ?>>
          </div>
        </div>

        <!-- Vai trò -->
        <div class="row">
          <div class="col-md-2" style="padding-bottom:5px;">Vai trò</div>
          <div class="col-md-10">
            <select name="role_id" class="form-control" required>
              <option value="">-- Chọn vai trò --</option>
              <?php foreach ($roles as $role): ?>
                <option value="<?php echo $role->id; ?>"
                  <?php echo (isset($record->role_id) && $record->role_id == $role->id) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($role->name); ?>
                </option>
              <?php endforeach; ?>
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
              <i class="fa fa-save"></i>
              <?php echo isset($record->id) ? 'Cập nhật người dùng' : 'Lưu người dùng'; ?>
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>
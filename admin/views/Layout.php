<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản trị hệ thống</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #F8E21C;
      --accent: #F8E21C;
      --bg: #F9FAFB;
      --surface: #FFFFFF;
      --text: #1E293B;
      --muted: #64748B;
      --radius: 14px;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      --transition: all 0.25s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Quicksand", sans-serif;
      background: var(--bg);
      color: var(--text);
      display: flex;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* SIDEBAR */
  .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 250px;
      background: #111;
      border-right: 1px solid #333;
      display: flex;
      flex-direction: column;
      padding-top: 24px;
      padding-bottom: 24px;  /* thêm khoảng cách dưới */
      box-shadow: var(--shadow);
      transition: var(--transition);
      color: #fff;
      
      overflow-y: auto; /* cho phép cuộn dọc khi nội dung dài */
      scrollbar-width: thin;       /* Firefox */
      scrollbar-color: #cbd5e1 #111; /* Firefox: màu thumb / track */
    }


    .sidebar a {
      color: #ccc;
      text-decoration: none;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: background 0.2s, color 0.2s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background: #1f1f1f;
      color: #fff;
    }


    .sidebar h3 {
      text-align: center;
      color: var(--primary);
      font-weight: 700;
      margin-bottom: 28px;
      letter-spacing: 0.5px;
      font-size: 20px;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 20px;
      color: #fff;
      /* 👈 chữ trắng */
      text-decoration: none;
      border-radius: 0 var(--radius) var(--radius) 0;
      transition: var(--transition);
      font-weight: 500;
    }

    .sidebar a:hover {
      background: #222;
      /* hover xám đậm nhẹ */
      color: var(--primary);
      /* chữ vàng nổi bật khi hover */
    }

    .sidebar a.active {
      background: var(--primary);
      color: #111;
      /* chữ đen trên nền vàng */
      font-weight: 600;
    }


    .sidebar a i {
      font-size: 18px;
    }

    .sidebar a.logout-link {
      margin-top: auto;
      border-top: 1px solid #E5E7EB;
      padding-top: 15px;
      color: #EF4444;
      font-weight: 600;
    }

    .sidebar a.logout-link:hover {
      background: #FEF2F2;
    }

    /* MAIN */
    .main-content {
      margin-left: 250px;
      padding: 32px;
      flex: 1;
      min-height: 100vh;
      transition: var(--transition);
    }

    /* TOPBAR */
    .topbar {
      background: var(--surface);
      padding: 16px 24px;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: var(--transition);
    }

    .topbar:hover {
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
      transform: translateY(-2px);
    }

    .topbar h5 {
      margin: 0;
      color: var(--primary);
      font-weight: 600;
      font-size: 18px;
    }

    .admin-info {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--text);
      font-weight: 500;
    }

    /* CONTENT */
    .content {
      margin-top: 28px;
      background: var(--surface);
      border-radius: var(--radius);
      padding: 25px 30px;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }

    .content:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }

    /* SCROLLBAR */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-thumb {
      background-color: #cbd5e1;
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background-color: #94a3b8;
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <h3>QUẢN TRỊ</h3>

    <a href="index.php" class="<?php echo (!isset($_GET['controller'])) ? 'active' : ''; ?>">
      <i class="bi bi-bar-chart-line"></i> Thống kê
    </a>

    <a href="index.php?controller=categories" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'categories') ? 'active' : ''; ?>">
      <i class="bi bi-list-ul"></i> Danh mục sản phẩm
    </a>



    <a href="index.php?controller=products" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'products') ? 'active' : ''; ?>">
      <i class="bi bi-box-seam"></i> Sản phẩm
    </a>


    <a href="index.php?controller=brands" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'brands') ? 'active' : ''; ?>">
      <i class="bi bi-star"></i> Thương hiệu
    </a>

    <a href="index.php?controller=flashsales"
      class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'flashsales') ? 'active' : ''; ?>">
      <i class="bi bi-lightning-charge"></i> Flash Sales
    </a>


    <a href="index.php?controller=suppliers"
      class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'suppliers') ? 'active' : ''; ?>">
      <i class="bi bi-truck"></i> Nhà cung cấp
    </a>

    <a href="index.php?controller=purchaseorders" 
      class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'purchaseorders') ? 'active' : ''; ?>">
      <i class="bi bi-journal-plus"></i> Quản lý nhập hàng
    </a>

    <a href="index.php?controller=orders" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'orders') ? 'active' : ''; ?>">
      <i class="bi bi-cart"></i> Đơn hàng
    </a>

    <a href="index.php?controller=comments" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'comments') ? 'active' : ''; ?>">
      <i class="bi bi-chat-dots"></i> Bình luận
    </a>
    <a href="index.php?controller=coupons"
      class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'coupons') ? 'active' : ''; ?>">
      <i class="bi bi-ticket-perforated"></i> Mã giảm giá
    </a>

    <a href="index.php?controller=news" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'news') ? 'active' : ''; ?>">
      <i class="bi bi-newspaper"></i> Tin tức
    </a>
    <a href="index.php?controller=users" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'users') ? 'active' : ''; ?>">
      <i class="bi bi-people"></i> Quản lý User
    </a>
    <a href="index.php?controller=customers" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'customers') ? 'active' : ''; ?>">
      <i class="bi bi-person-badge"></i> Thành viên
    </a>
    <a href="index.php?controller=roles"
      class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'roles') ? 'active' : ''; ?>">
      <i class="bi bi-shield-lock"></i> Phân quyền
    </a>

    <a href="index.php?controller=chat" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'chat') ? 'active' : ''; ?>">
      <i class="bi bi-chat-left-text"></i> Chat trực tuyến
    </a>

    <a href="index.php?controller=login&action=logout" class="logout-link">
      <i class="bi bi-box-arrow-left"></i> Đăng xuất
    </a>
  </div>

  <div class="main-content">
    <div class="topbar">
      <h5>Bảng điều khiển</h5>
      <div class="admin-info"><i class="bi bi-person-circle"></i> Admin</div>
    </div>

    <div class="content">
      <?php echo $this->view; ?>
    </div>
  </div>
</body>

</html>
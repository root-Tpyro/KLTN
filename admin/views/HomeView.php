<?php
//load file layout.php vao day
$this->layoutPath = "Layout.php";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bảng điều khiển</title>
  <style>
    body {
      font-family: "Quicksand", sans-serif;
      margin: 0;
      background-color: #f9f9f9;
      color: #333;
    }

    .dashboard-container {
      padding: 40px;
      max-width: 1200px;
      margin: auto;
    }

    h1 {
      text-align: center;
      color: #222;
      font-weight: 600;
    }

    /* Hộp thống kê */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 25px;
      margin-top: 40px;
    }

    .stat-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 25px;
      text-align: center;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
      border-top: 5px solid #F8E21C;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }

    .stat-number {
      font-size: 36px;
      color: #222;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .stat-label {
      font-size: 16px;
      color: #666;
      margin-bottom: 15px;
    }

    .stat-link {
      text-decoration: none;
      font-weight: 600;
      color: #F8E21C;
      transition: color 0.2s;
    }

    .stat-link:hover {
      color: #d4c100;
    }

    /* Biểu đồ */
    .chart-container {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      margin-top: 50px;
    }

    .chart-container h3 {
      text-align: center;
      margin-bottom: 25px;
      color: #222;
    }

    canvas {
      max-width: 100%;
      height: 350px;
    }

    @media (max-width: 600px) {
      .dashboard-container {
        padding: 20px;
      }
    }
  </style>
</head>

<body>
  <div class="dashboard-container">
    <h1>Thống kê tổng quan</h1>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number"><?= $totalOrders ?></div>
        <div class="stat-label">Đơn hàng</div>
        <a href="index.php?controller=orders" class="stat-link">Xem thêm &raquo;</a>
      </div>

      <div class="stat-card">
        <div class="stat-number"><?= $totalPosts ?></div>
        <div class="stat-label">Bài viết</div>
        <a href="index.php?controller=news" class="stat-link">Xem thêm &raquo;</a>
      </div>

      <div class="stat-card">
        <div class="stat-number"><?= $totalProducts ?></div>
        <div class="stat-label">Sản phẩm</div>
        <a href="index.php?controller=products" class="stat-link">Xem thêm &raquo;</a>
      </div>

      <div class="stat-card">
        <div class="stat-number"><?= $totalCustomers ?></div>
        <div class="stat-label">Người dùng</div>
        <a href="index.php?controller=customers" class="stat-link">Xem thêm &raquo;</a>
      </div>
    </div>

    <div class="chart-container">
      <h3>Biểu đồ doanh thu theo tháng</h3>
      <canvas id="revenueChart"></canvas>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const doanhThu = <?= json_encode($monthlyRevenue); ?>;

    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6','Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'],
        datasets: [{
          label: 'Doanh thu (VNĐ)',
          data: doanhThu,
          borderColor: '#F8E21C',
          backgroundColor: 'rgba(248, 226, 28, 0.25)',
          fill: true,
          tension: 0.35,
          pointRadius: 5,
          pointHoverRadius: 8,
          pointBackgroundColor: '#F8E21C',
          pointBorderColor: '#fff'
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'top' },
          tooltip: {
            mode: 'index',
            intersect: false,
            callbacks: {
              label: context => context.dataset.label + ': ' + context.parsed.y.toLocaleString('vi-VN') + ' đ'
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: value => value.toLocaleString('vi-VN') + ' đ'
            },
            title: { display: true, text: 'Đơn vị: VNĐ' }
          },
          x: {
            title: { display: true, text: 'Tháng trong năm' }
          }
        }
      }
    });
  </script>
</body>
</html>

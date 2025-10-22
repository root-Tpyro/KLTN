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
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f3f6fb;
      --card: #ffffff;
      --muted: #6b7280;
      --accent: #FFB300;
      --accent-2: #1E88E5;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: "Poppins", system-ui, Arial;
      background: linear-gradient(180deg, #eef2f7 0%, #f6fafc 100%);
      color: #111827;
      padding: 28px;
    }

    .wrap {
      max-width: 1200px;
      margin: 0 auto;
    }

    .header {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 18px;
    }

    .logo {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, var(--accent), #ffda77);
      box-shadow: 0 6px 18px rgba(255, 179, 0, 0.12);
      font-weight: 700;
      color: #fff;
      font-size: 20px;
    }

    h1 {
      margin: 0;
      font-size: 20px;
      font-weight: 600;
    }

    p.sub {
      margin: 0;
      color: var(--muted);
      font-size: 13px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 18px;
      margin-top: 22px;
      margin-bottom: 26px;
    }

    .card {
      background: var(--card);
      padding: 18px;
      border-radius: 14px;
      box-shadow: 0 8px 30px rgba(13, 30, 60, 0.06);
      display: flex;
      flex-direction: row;
      gap: 12px;
      align-items: center;
    }

    .card .icon {
      width: 56px;
      height: 56px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: #fff;
    }

    .card h3 {
      margin: 0;
      font-size: 14px;
      color: var(--muted);
    }

    .card .value {
      font-weight: 700;
      font-size: 18px;
      margin-top: 6px;
    }

    .icon.rev {
      background: linear-gradient(135deg, #FFB300, #FF8A00);
    }

    .icon.ord {
      background: linear-gradient(135deg, #1E88E5, #4FC3F7);
    }

    .icon.prod {
      background: linear-gradient(135deg, #4CAF50, #8BC34A);
    }

    .icon.cust {
      background: linear-gradient(135deg, #A78BFA, #6EE7B7);
    }

    .chart-box {
      background: var(--card);
      border-radius: 18px;
      padding: 18px;
      box-shadow: 0 10px 40px rgba(12, 30, 50, 0.06);
    }

    .chart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 6px;
    }

    .legend {
      display: flex;
      gap: 12px;
      align-items: center;
      font-size: 14px;
      color: var(--muted);
    }

    .dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
    }

    .dot.rev {
      background: linear-gradient(135deg, #ffbf3b, #ff8a00);
    }

    .dot.ord {
      background: linear-gradient(135deg, #1e88e5, #4fc3f7);
    }
  </style>
</head>

<body>
  <div class="wrap">
    <div class="header">
      <div class="logo">DB</div>
      <div>
        <h1>Bảng điều khiển thống kê doanh thu & đơn hàng</h1>
        <p class="sub">Dữ liệu thống kê thực tế — cập nhật theo tháng</p>
      </div>
    </div>

    <!-- Thống kê tổng -->
    <div class="cards">
      <div class="card">
        <div class="icon rev">₫</div>
        <div>
          <h3>Tổng doanh thu</h3>
          <div class="value"><?= number_format(array_sum($monthlyRevenue), 0, ',', '.') ?> ₫</div>
        </div>
      </div>

      <div class="card">
        <div class="icon ord">🛒</div>
        <div>
          <h3>Tổng đơn hàng</h3>
          <div class="value"><?= $totalOrders ?></div>
        </div>
      </div>

      <div class="card">
        <div class="icon prod">📦</div>
        <div>
          <h3>Sản phẩm</h3>
          <div class="value"><?= $totalProducts ?></div>
        </div>
      </div>

      <div class="card">
        <div class="icon cust">👤</div>
        <div>
          <h3>Người dùng</h3>
          <div class="value"><?= $totalCustomers ?></div>
        </div>
      </div>
    </div>

    <!-- Biểu đồ doanh thu & đơn hàng -->
    <div class="chart-box">
      <div class="chart-header">
        <div style="display:flex;flex-direction:column;">
          <strong style="font-size:16px">Biểu đồ Doanh thu & Tổng đơn hàng theo tháng</strong>
          <span style="color:var(--muted);font-size:13px;margin-top:6px">Cập nhật dữ liệu từ hệ thống</span>
        </div>
        <div class="legend">
          <div style="display:flex;align-items:center;gap:8px"><span class="dot rev"></span> Doanh thu (VNĐ)</div>
          <div style="display:flex;align-items:center;gap:8px"><span class="dot ord"></span> Tổng đơn hàng</div>
        </div>
      </div>
      <div id="chart"></div>
    </div>
  </div>

  <script>
    const months = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
    const revenues = <?= json_encode($monthlyRevenue) ?>;
    const orders = <?= json_encode($monthlyOrders ?? array_fill(0, 12, 0)) ?>;

    const options = {
      series: [{
          name: 'Doanh thu',
          type: 'column',
          data: revenues
        },
        {
          name: 'Đơn hàng',
          type: 'line',
          data: orders
        }
      ],
      chart: {
        height: 460,
        stacked: false,
        toolbar: {
          show: false
        },
        zoom: {
          enabled: false
        }
      },
      stroke: {
        width: [0, 3],
        curve: 'smooth'
      },
      colors: ['#4CAF50', '#1565C0'],
      plotOptions: {
        bar: {
          borderRadius: 8,
          columnWidth: '45%',
          endingShape: 'rounded'
        }
      },
      dataLabels: {
        enabled: false
      },
      markers: {
        size: 5,
        colors: ['#1565C0'],
        strokeColors: '#1565C0',
        strokeWidth: 3,
        hover: {
          size: 9,
          sizeOffset: 3
        }
      },
      xaxis: {
        categories: months,
        labels: {
          style: {
            fontSize: '13px'
          }
        },
        title: {
          text: 'Tháng',
          style: {
            fontSize: '13px'
          }
        }
      },
      yaxis: [{
          title: {
            text: 'Doanh thu',
            style: {
              color: '#4CAF50',
              fontSize: '14px',
              fontWeight: 600
            }
          },
          labels: {
            style: {
              colors: '#4CAF50'
            },
            formatter: val => Math.round(val).toLocaleString('vi-VN') + ' ₫'
          }
        },
        {
          opposite: true,
          title: {
            text: 'Đơn hàng',
            style: {
              color: '#1565C0',
              fontSize: '14px',
              fontWeight: 600
            }
          },
          labels: {
            style: {
              colors: '#1565C0'
            },
            formatter: val => Math.round(val)
          }
        }
      ],
      tooltip: {
        shared: true,
        intersect: false,
        custom: function({
          series,
          dataPointIndex,
          w
        }) {
          const month = w.globals.labels[dataPointIndex];
          const doanhThu = series[0][dataPointIndex].toLocaleString('vi-VN') + ' ₫';
          const donHang = series[1][dataPointIndex] + ' đơn';
          return `
            <div style="background:#111;color:#fff;padding:10px 14px;border-radius:8px;font-size:13px;">
              <div style="font-weight:600;text-align:center;margin-bottom:6px">${month}</div>
              <div style="display:flex;align-items:center;gap:8px;margin:4px 0">
                <span style="width:8px;height:8px;background:#1565C0;border-radius:50%;display:inline-block"></span>
                <span>Đơn hàng:</span>
                <span style="margin-left:auto;font-weight:600;color:#4FC3F7">${donHang}</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;margin:4px 0">
                <span style="width:8px;height:8px;background:#4CAF50;border-radius:50%;display:inline-block"></span>
                <span>Doanh thu:</span>
                <span style="margin-left:auto;font-weight:600;color:#81C784">${doanhThu}</span>
              </div>
            </div>`;
        }
      },
      legend: {
        position: 'top',
        horizontalAlign: 'center',
        fontSize: '14px'
      },
      grid: {
        borderColor: '#eef2f3',
        row: {
          colors: ['#fafafa', 'transparent'],
          opacity: 0.6
        }
      }
    };

    new ApexCharts(document.querySelector("#chart"), options).render();
  </script>
</body>

</html>
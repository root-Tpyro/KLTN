<?php
//load file layout.php vao day
$this->layoutPath = "Layout.php";

// Kiểm tra năm lọc
$year = $_GET['year_only'] ?? $_GET['year'] ?? date('Y');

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

    /* Hiệu ứng phóng to khi hover biểu đồ */
    .chart-box {
      transition: all 0.35s ease;
      transform-origin: center center;
    }

    .chart-box:hover {
      transform: scale(1.05);
      /* Phóng to 5% */
      box-shadow: 0 16px 45px rgba(30, 136, 229, 0.15);
      /* Bóng nổi hơn khi hover */
      z-index: 10;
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

    /* -------------- */
    .bottom-section {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 22px;
      margin-top: 26px;
    }

    .table-box {
      background: var(--card);
      border-radius: 18px;
      padding: 18px;
      box-shadow: 0 10px 40px rgba(12, 30, 50, 0.06);
    }

    .table-box table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 12px;
      font-size: 14px;
    }

    .table-box th,
    .table-box td {
      padding: 10px 12px;
      border-bottom: 1px solid #eee;
    }

    .table-box th {
      text-align: left;
      background: #f9fafb;
      font-weight: 600;
    }
  </style>
</head>

<body>
  <div class="wrap">
    <div class="header" style="justify-content: space-between;">
      <div style="display:flex;align-items:center;gap:16px;">
        <div class="logo">DB</div>
        <div>
          <h1>Bảng điều khiển thống kê doanh thu & đơn hàng</h1>
          <p class="sub">Dữ liệu thống kê thực tế — cập nhật theo tháng</p>
        </div>
      </div>

      <form method="get" style="display:flex;align-items:center;gap:10px;">
        <input type="hidden" name="controller" value="home">
        <input type="hidden" name="action" value="index">

        <!-- Loại lọc -->
        <select name="filter_type" id="filter_type" onchange="toggleFilterInputs()"
          style="padding:6px 10px;border-radius:6px;border:1px solid #ccc;">
          <option value="month" <?= (isset($_GET['filter_type']) && $_GET['filter_type'] == 'month') ? 'selected' : '' ?>>Theo tháng</option>
          <option value="year" <?= (!isset($_GET['filter_type']) || $_GET['filter_type'] == 'year') ? 'selected' : '' ?>>Theo năm</option>
        </select>

        <!-- Theo tháng -->
        <div id="filter_month" style="display:none;align-items:center;gap:10px;">
          <select name="month" style="padding:6px 10px;border-radius:6px;border:1px solid #ccc;">
            <option value="">-- Chọn tháng --</option>
            <?php for ($m = 1; $m <= 12; $m++): ?>
              <option value="<?= $m ?>" <?= isset($_GET['month']) && $_GET['month'] == $m ? 'selected' : '' ?>>
                Tháng <?= $m ?>
              </option>
            <?php endfor; ?>
          </select>

          <select name="year" style="padding:6px 10px;border-radius:6px;border:1px solid #ccc;">
            <?php
            $currentYear = date('Y');
            for ($y = $currentYear; $y >= $currentYear - 5; $y--):
            ?>
              <option value="<?= $y ?>" <?= isset($_GET['year']) && $_GET['year'] == $y ? 'selected' : '' ?>>
                Năm <?= $y ?>
              </option>
            <?php endfor; ?>
          </select>
        </div>

        <!-- Theo năm -->
        <div id="filter_year" style="display:none;">
          <input type="number" name="year_only" placeholder="Nhập năm (VD: 2024)"
            value="<?= $_GET['year_only'] ?? '' ?>"
            style="padding:6px 10px;border-radius:6px;border:1px solid #ccc;width:160px;">
        </div>

        <button type="submit"
          style="background:#1E88E5;color:white;border:none;padding:6px 14px;border-radius:6px;cursor:pointer;">
          Lọc
        </button>
        <?php
        $exportParams = $_GET;
        $exportParams['controller'] = 'home';
        $exportParams['action'] = 'exportExcel';
        $exportUrl = 'index.php?' . http_build_query($exportParams);
      ?>
      <a href="<?= htmlspecialchars($exportUrl) ?>"
        style="background:#4CAF50;color:#fff;padding:6px 14px;border-radius:6px;text-decoration:none;font-weight:600;">
        📊 Xuất Excel
      </a>

      </form>

      <script>
        function toggleFilterInputs() {
          const type = document.getElementById('filter_type').value;
          document.getElementById('filter_month').style.display = (type === 'month') ? 'flex' : 'none';
          document.getElementById('filter_year').style.display = (type === 'year') ? 'block' : 'none';
        }
        toggleFilterInputs(); // Gọi khi load trang
      </script>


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
    <!-- Biểu đồ danh mục & khách hàng thân thiết -->
    <div class="bottom-section">

      <!-- Biểu đồ tròn -->
      <div class="chart-box">
        <div style="font-size:16px;font-weight:600;margin-bottom:12px;">
          Tỉ lệ doanh thu theo danh mục
        </div>
        <div id="pieChart" style="height: 340px;"></div>
      </div>

      <!-- Bảng khách hàng thân thiết -->
      <div class="table-box">
        <div style="font-size:16px;font-weight:600;margin-bottom:12px;">
          Khách hàng thân thiết
        </div>
        <table>
          <thead>
            <tr>
              <th>Khách hàng</th>
              <th>Số đơn</th>
              <th>Tổng chi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($topCustomers)): ?>
              <?php foreach ($topCustomers as $customer): ?>
                <tr>
                  <td><?= htmlspecialchars($customer->customer_name); ?></td>
                  <td><?= number_format($customer->total_orders); ?></td>
                  <td><?= number_format($customer->total_spent, 0, ',', '.'); ?> ₫</td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="3" style="text-align:center;color:#999;">Chưa có dữ liệu</td>
              </tr>
            <?php endif; ?>
          </tbody>

        </table>
      </div>

    </div>

  </div>
  <!-- Bảng Top 10 sản phẩm bán chạy -->
  <!-- Bảng Top 10 sản phẩm bán chạy -->
  <div class="table-box" style="margin-top: 26px;">
    <div style="font-size:16px;font-weight:600;margin-bottom:12px;">
      Top sản phẩm bán chạy
    </div>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Sản phẩm</th>
          <th>Giá bán (₫)</th>
          <th>Số lượng bán</th>
          <th>Tổng tiền (₫)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($topProducts)): ?>
          <?php foreach ($topProducts as $index => $product): ?>
            <tr>
              <td><?= $index + 1 ?></td>
              <td style="display:flex;align-items:center;gap:10px;white-space:normal;word-break:break-word;max-width:400px;">
                <?php if (!empty($product->photo)): ?>
                  <img src="../assets/upload/products/<?= htmlspecialchars($product->photo); ?>"
                    alt="<?= htmlspecialchars($product->name); ?>"
                    style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                <?php else: ?>
                  <div style="width:50px;height:50px;background:#eee;border-radius:8px;"></div>
                <?php endif; ?>
                <span><?= htmlspecialchars($product->name); ?></span>
              </td>
              <?php
              $finalPrice = $product->price * (100 - $product->discount) / 100;
              ?>
              <td><?= number_format($finalPrice, 0, ',', '.'); ?></td>
              <td><?= number_format($product->total_quantity); ?></td>
              <td><?= number_format($product->total_revenue, 0, ',', '.'); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" style="text-align:center;color:#999;">Chưa có dữ liệu</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if (isset($numPages) && $numPages > 1): ?>
    <div style="margin-top: 20px; text-align: right; margin-right: 10px;">

      <span style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 8px; background: #fff; color: #333;">
        Trang
      </span>

      <?php
      // Giữ lại các tham số lọc khi chuyển trang
      $queryParams = [
        'controller' => 'home',
        'action' => 'index',
        'filter_type' => $_GET['filter_type'] ?? '',
        'year' => $_GET['year'] ?? '',
        'month' => $_GET['month'] ?? '',
        'quarter' => $_GET['quarter'] ?? '',
        'year_only' => $_GET['year_only'] ?? '',
        'week_option' => $_GET['week_option'] ?? '',
        'from' => $_GET['from'] ?? '',
        'to' => $_GET['to'] ?? ''
      ];
      ?>

      <?php for ($i = 1; $i <= $numPages; $i++): ?>
        <?php
        $queryParams['p'] = $i;
        $url = 'index.php?' . http_build_query($queryParams);
        ?>
        <a href="<?= htmlspecialchars($url) ?>"
          style="
         display: inline-block;
         padding: 6px 12px;
         border-radius: 8px;
         margin-left: 4px;
         font-weight: 600;
         text-decoration: none;
         border: 1px solid #ccc;
         background: <?= (isset($_GET['p']) && $_GET['p'] == $i) || (!isset($_GET['p']) && $i == 1) ? '#F8E21C' : '#fff' ?>;
         color: <?= (isset($_GET['p']) && $_GET['p'] == $i) || (!isset($_GET['p']) && $i == 1) ? '#000' : '#333' ?>;
       ">
          <?= $i ?>
        </a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>

  <script>
    const filterType = "<?= $_GET['filter_type'] ?? 'year' ?>";
    const selectedMonth = "<?= $_GET['month'] ?? '' ?>";
    const selectedYear = "<?= $_GET['year'] ?? '' ?>";

    let months = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
    let revenues = <?= json_encode($monthlyRevenue) ?>;
    let orders = <?= json_encode($monthlyOrders ?? array_fill(0, 12, 0)) ?>;

    // Nếu lọc theo tháng thì chỉ hiển thị 1 cột duy nhất
    if (filterType === 'month' && selectedMonth) {
      const monthIndex = parseInt(selectedMonth) - 1;
      months = [`Tháng ${selectedMonth}`];
      revenues = [revenues[monthIndex] ?? 0];
      orders = [orders[monthIndex] ?? 0];
    }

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
          },
          min: 0
        },
        {
          opposite: true,
          min: 0,
          max: (() => {
            const maxOrders = Math.max(...orders);
            if (maxOrders <= 10) return Math.ceil(maxOrders / 5) * 5;
            if (maxOrders <= 30) return Math.ceil(maxOrders / 10) * 10;
            return Math.ceil(maxOrders / 20) * 20;
          })(),
          tickAmount: 5,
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

  <script>
    const pieOptions = {
      series: Object.values(<?= json_encode($categorySales) ?>),
      labels: Object.keys(<?= json_encode($categorySales) ?>),
      chart: {
        type: 'donut',
        height: 340
      },
      colors: ['#FFB300', '#1E88E5', '#66BB6A', '#AB47BC', '#FF7043'],
      dataLabels: {
        enabled: true,
        formatter: val => val.toFixed(1) + '%'
      },
      tooltip: {
        y: {
          formatter: val => val.toLocaleString('vi-VN') + ' ₫'
        }
      },
      legend: {
        position: 'bottom'
      }
    };

    new ApexCharts(document.querySelector("#pieChart"), pieOptions).render();
  </script>

</body>

</html>
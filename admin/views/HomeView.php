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
    <!-- Biểu đồ doanh thu -->
    <div class="chart-box">
      <div class="chart-header">
        <strong style="font-size:16px">📈 Biểu đồ Doanh thu theo tháng</strong>
        <span style="color:var(--muted);font-size:13px;">(Đơn vị: VNĐ)</span>
      </div>
      <div id="revenueChart"></div>
    </div>

    <!-- Biểu đồ tổng đơn hàng -->
    <div class="chart-box" style="margin-top:22px;">
      <div class="chart-header">
        <strong style="font-size:16px">🛒 Biểu đồ Tổng đơn hàng theo tháng</strong>
      </div>
      <div id="orderChart"></div>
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
      <!-- ----- -->
      <!-- Biểu đồ cột: Số lượng bán theo danh mục -->
      <div class="chart-box" id="product-sales-chart" style="width: 100%; margin-top: 22px; grid-column: span 2;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
          <div style="font-size:16px;font-weight:600;">📦 Số lượng bán theo danh mục</div>
          <select id="categorySelect" style="padding:6px 10px;border-radius:6px;border:1px solid #ccc;" onchange="redirectCategory(this)">
            <option value="">-- Chọn danh mục --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= ($selectedCategoryId == $cat['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div id="categoryBarChart" style="height: 500px;"></div>
      </div>

      <script>
        function redirectCategory(select) {
          const category = select.value;

          // 👉 Lưu vị trí cuộn hiện tại vào sessionStorage
          sessionStorage.setItem('scrollPosition', window.scrollY);

          const url = new URL(window.location.href);
          url.searchParams.set('category', category);
          url.hash = 'product-sales-chart';

          // Dùng replace để không tạo lịch sử mới
          window.location.replace(url.toString());
        }

        window.addEventListener('DOMContentLoaded', () => {
          // 👉 Khôi phục vị trí cuộn nếu có
          const savedPosition = sessionStorage.getItem('scrollPosition');
          if (savedPosition) {
            window.scrollTo(0, parseInt(savedPosition));
            sessionStorage.removeItem('scrollPosition');
          }
        });
      </script>





      <script>
        // ====== DỮ LIỆU PHP TRUYỀN VÀO JS ======
        const productSales = <?= json_encode($productSales ?? []) ?>;

        // Lấy mảng tên sản phẩm và số lượng
        const productNames = productSales.map(item => item.product_name);
        const productQuantities = productSales.map(item => parseInt(item.total_sold));

        const categorySelect = document.getElementById('categorySelect');
        const ctx = document.querySelector("#categoryBarChart");

        let chart;

        function renderProductChart() {
          const options = {
            series: [{
              name: 'Số lượng bán',
              data: productQuantities
            }],
            chart: {
              type: 'bar',
              height: 450,
              toolbar: {
                show: false
              },
              animations: {
                enabled: true,
                easing: 'easeInOut',
                speed: 800
              }
            },
            colors: ['#42A5F5'],
            fill: {
              type: 'gradient',
              gradient: {
                type: "vertical",
                shadeIntensity: 0.4,
                gradientToColors: ['#1E88E5'],
                opacityFrom: 0.9,
                opacityTo: 0.7,
                stops: [0, 100]
              }
            },
            plotOptions: {
              bar: {
                borderRadius: 8,
                columnWidth: '45%',
                distributed: true,
              }
            },
            dataLabels: {
              enabled: true,
              formatter: val => val.toLocaleString('vi-VN'),
              style: {
                fontSize: '13px',
                fontWeight: 600
              }
            },
            xaxis: {
              categories: productNames,
              labels: {
                style: {
                  fontSize: '12px',
                  colors: '#555'
                },
                rotate: -45,
                trim: false
              },
              title: {
                text: 'Sản phẩm',
                style: {
                  fontWeight: 600
                }
              }
            },
            yaxis: {
              title: {
                text: 'Số lượng bán',
                style: {
                  color: '#1E88E5',
                  fontWeight: 600
                }
              },
              labels: {
                formatter: val => Math.round(val)
              }
            },
            tooltip: {
              y: {
                formatter: val => Math.round(val) + ' sản phẩm'
              },
              theme: 'light'
            }
          };

          if (chart) chart.destroy();
          chart = new ApexCharts(ctx, options);
          chart.render();
        }

        // Render lần đầu
        renderProductChart();

        // Khi chọn danh mục khác
        categorySelect.addEventListener('change', (e) => {
          const selectedId = e.target.value;
          window.location = `index.php?controller=home&category=${selectedId}`;
        });
      </script>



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

    if (filterType === 'month' && selectedMonth) {
      const monthIndex = parseInt(selectedMonth) - 1;
      months = [`Tháng ${selectedMonth}`];
      revenues = [revenues[monthIndex] ?? 0];
      orders = [orders[monthIndex] ?? 0];
    }

    // ======== BIỂU ĐỒ DOANH THU (Bar Gradient) ========
    // ======== BIỂU ĐỒ DOANH THU ========
    const revenueChart = {
      series: [{
        name: 'Doanh thu (₫)',
        data: revenues
      }],
      chart: {
        type: 'bar',
        height: 400,
        toolbar: {
          show: false
        },
        animations: {
          enabled: true,
          easing: 'easeInOutCubic',
          speed: 900
        }
      },
      colors: ['#FFB74D'],
      fill: {
        type: 'gradient',
        gradient: {
          type: "vertical",
          shadeIntensity: 0.4,
          gradientToColors: ['#FF7043'],
          opacityFrom: 0.95,
          opacityTo: 0.85,
          stops: [0, 90, 100]
        }
      },
      plotOptions: {
        bar: {
          borderRadius: 10,
          columnWidth: '40%',
          endingShape: 'rounded',
          distributed: false,
          colors: {
            backgroundBarColors: ['#f9f9f9']
          }
        }
      },
      dataLabels: {
        enabled: true,
        background: {
          enabled: true,
          foreColor: '#333',
          borderRadius: 6,
          padding: 4,
          opacity: 0.8,
          borderWidth: 0,
        },
        style: {
          fontSize: '13px',
          fontWeight: 600
        },
        formatter: val => val ? val.toLocaleString('vi-VN') : '0'
      },
      xaxis: {
        categories: months,
        labels: {
          style: {
            fontSize: '13px',
            colors: '#444'
          }
        },
        title: {
          text: 'Tháng',
          style: {
            fontSize: '13px',
            fontWeight: 600
          }
        }
      },
      yaxis: {
        title: {
          text: 'Doanh thu (VNĐ)',
          style: {
            color: '#FF7043',
            fontSize: '14px',
            fontWeight: 600
          }
        },
        labels: {
          formatter: val => val.toLocaleString('vi-VN') + ' ₫'
        }
      },
      tooltip: {
        theme: 'light',
        style: {
          fontSize: '13px'
        },
        y: {
          formatter: val => val.toLocaleString('vi-VN') + ' ₫'
        }
      },
      grid: {
        borderColor: '#f2f2f2',
        row: {
          colors: ['transparent'],
          opacity: 0.1
        }
      },
      legend: {
        position: 'top',
        horizontalAlign: 'center',
        fontWeight: 600,
        markers: {
          width: 12,
          height: 12,
          radius: 12
        }
      }
    };
    new ApexCharts(document.querySelector("#revenueChart"), revenueChart).render();


    // ======== BIỂU ĐỒ ĐƠN HÀNG ========
    const orderChart = {
      series: [{
        name: 'Đơn hàng',
        data: orders
      }],
      chart: {
        type: 'area',
        height: 400,
        toolbar: {
          show: false
        },
        animations: {
          enabled: true,
          easing: 'easeOutCubic',
          speed: 1000
        }
      },
      colors: ['#42A5F5'],
      stroke: {
        width: 3,
        curve: 'smooth',
        colors: ['#1E88E5']
      },
      fill: {
        type: 'gradient',
        gradient: {
          shadeIntensity: 0.4,
          gradientToColors: ['#5C6BC0'],
          opacityFrom: 0.6,
          opacityTo: 0.05,
          stops: [0, 100]
        }
      },
      markers: {
        size: 5,
        colors: ['#fff'],
        strokeColors: '#1E88E5',
        strokeWidth: 3,
        hover: {
          size: 8
        },
        discrete: [],
        shape: "circle"
      },
      dataLabels: {
        enabled: false
      },
      xaxis: {
        categories: months,
        labels: {
          style: {
            fontSize: '13px',
            colors: '#444'
          }
        },
        title: {
          text: 'Tháng',
          style: {
            fontSize: '13px',
            fontWeight: 600
          }
        }
      },
      yaxis: {
        title: {
          text: 'Số đơn hàng',
          style: {
            color: '#1E88E5',
            fontSize: '14px',
            fontWeight: 600
          }
        },
        min: 0,
        labels: {
          formatter: val => Math.round(val)
        }
      },
      tooltip: {
        theme: 'light',
        style: {
          fontSize: '13px'
        },
        marker: {
          show: true
        },
        y: {
          formatter: val => Math.round(val) + ' đơn'
        },
        x: {
          show: true
        }
      },
      grid: {
        borderColor: '#f2f2f2',
        row: {
          colors: ['transparent'],
          opacity: 0.1
        }
      },
      legend: {
        position: 'top',
        horizontalAlign: 'center',
        fontWeight: 600
      }
    };
    new ApexCharts(document.querySelector("#orderChart"), orderChart).render();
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
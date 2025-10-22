<?php
// test.php - Thống kê Top sản phẩm bán chạy demo

// --- Fake dữ liệu thống kê ---
$products = [
    ["name" => "iPhone 15 Pro Max", "sold" => 120],
    ["name" => "Samsung Galaxy S24 Ultra", "sold" => 95],
    ["name" => "MacBook Air M3", "sold" => 80],
    ["name" => "AirPods Pro 2", "sold" => 60],
    ["name" => "iPad Pro M2", "sold" => 45],
    ["name" => "Apple Watch S9", "sold" => 35],
    ["name" => "Xiaomi 14", "sold" => 25],
    ["name" => "Asus Zenbook 14", "sold" => 18],
];

// --- Lấy dữ liệu JSON cho Chart.js ---
$productNames = json_encode(array_column($products, "name"));
$productSold = json_encode(array_column($products, "sold"));
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê sản phẩm bán chạy</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        .dashboard {
            max-width: 1000px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
            font-weight: 600;
            color: #333;
        }

        p.subtitle {
            text-align: center;
            color: #777;
            margin-top: 0;
            margin-bottom: 30px;
        }

        canvas {
            max-width: 100%;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #888;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <h2>📦 Top sản phẩm bán chạy nhất</h2>
        <p class="subtitle">Thống kê số lượng bán ra - Dữ liệu minh họa</p>
        <canvas id="topProductsChart" height="400"></canvas>
        <div class="footer">© 2025 Dashboard Demo - Chart.js</div>
    </div>

    <script>
        const ctx = document.getElementById('topProductsChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo $productNames; ?>,
                datasets: [{
                    label: 'Số lượng bán',
                    data: <?php echo $productSold; ?>,
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.85)',
                        'rgba(54, 162, 235, 0.85)',
                        'rgba(255, 206, 86, 0.85)',
                        'rgba(255, 99, 132, 0.85)',
                        'rgba(153, 102, 255, 0.85)',
                        'rgba(255, 159, 64, 0.85)',
                        'rgba(100, 181, 246, 0.85)',
                        'rgba(144, 202, 249, 0.85)',
                    ],
                    borderRadius: 10,
                    hoverBackgroundColor: 'rgba(0,0,0,0.1)',
                }]
            },
            options: {
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Top 8 sản phẩm bán chạy nhất',
                        font: {
                            size: 16,
                            weight: 'bold'
                        },
                        color: '#333'
                    },
                    tooltip: {
                        backgroundColor: '#222',
                        titleColor: '#fff',
                        bodyColor: '#0f0',
                        callbacks: {
                            label: (ctx) => ` ${ctx.parsed.x} sản phẩm`
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: '#eee'
                        },
                        title: {
                            display: true,
                            text: 'Số lượng bán',
                            color: '#555'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#333',
                            font: {
                                size: 13
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
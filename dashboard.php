<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT username, role FROM users WHERE id=$user_id")->fetch_assoc();
$username = $user['username'];
$role = $user['role'];

$is_admin = ($role === 'admin');
$is_kasir = ($role === 'kasir');


$total_produk = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$total_transaksi = $conn->query("SELECT COUNT(*) AS total FROM transactions")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_pemasukan = $conn->query("SELECT SUM(total_amount) AS total FROM transactions")->fetch_assoc()['total'] ?? 0;
$total_pengeluaran = $conn->query("SELECT SUM(amount) AS total FROM expenses")->fetch_assoc()['total'] ?? 0;

$riwayat_result = $conn->query("SELECT id, transaction_date, total_amount, payment_method FROM transactions ORDER BY transaction_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Toko Baju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #2e3192, #1bffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, #1c1f2b, #343a40);
            color: #fff;
            padding: 30px 20px;
            box-shadow: 4px 0px 12px rgba(0,0,0,0.3);
        }
        .sidebar h4 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #1bffff;
        }
        .sidebar p {
            text-align: center;
            color: #bbb;
            font-size: 14px;
            margin-bottom: 30px;
        }
        .sidebar a {
            color: #ddd;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            margin: 8px 0;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .sidebar a:hover {
            background: linear-gradient(90deg, #2e3192, #1bffff);
            color: #fff;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        }
        .content {
            flex: 1;
            padding: 40px;
            color: #fff;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0px 6px 16px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-6px);
        }
        .card h5 {
            font-weight: 600;
        }
        .card p {
            font-size: 24px;
            font-weight: bold;
        }
        .card .bi {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }
        .table th {
            background: linear-gradient(90deg, #2e3192, #1bffff);
            color: #fff;
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
    <div class="content">
        <h1 class="mb-4">Dashboard</h1>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card text-center text-dark p-3" style="background: linear-gradient(135deg,#89f7fe,#66a6ff);">
                    <i class="bi bi-bag-check"></i>
                    <h5>Total Produk</h5>
                    <p><?= $total_produk ?></p>
                    <a href="produk.php" class="btn btn-light btn-sm">Lihat Produk</a>
                </div>
            </div>

           
            <div class="col-md-3">
                <div class="card text-center text-dark p-3" style="background: linear-gradient(135deg,#ffecd2,#fcb69f);">
                    <i class="bi bi-cash-coin"></i>
                    <h5>Total Transaksi</h5>
                    <p><?= $total_transaksi ?></p>
                    <a href="transaksi.php" class="btn btn-light btn-sm">Lihat Transaksi</a>
                </div>
            </div>

            
            <?php if ($is_admin): ?>
            <div class="col-md-3">
                <div class="card text-center text-dark p-3" style="background: linear-gradient(135deg,#fddb92,#d1fdff);">
                    <i class="bi bi-people-fill"></i>
                    <h5>Total Pengguna</h5>
                    <p><?= $total_users ?></p>
                    <a href="pengguna.php" class="btn btn-light btn-sm">Lihat Pengguna</a>
                </div>
            </div>

            
            <div class="col-md-3">
                <div class="card text-center text-dark p-3" style="background: linear-gradient(135deg,#f6d365,#fda085);">
                    <i class="bi bi-wallet-fill"></i>
                    <h5>Total Pengeluaran</h5>
                    <p>Rp <?= number_format($total_pengeluaran, 2, ',', '.') ?></p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center text-dark p-3" style="background: linear-gradient(135deg,#c3cfe2,#c3cfe2);">
                    <i class="bi bi-clipboard-data"></i>
                    <h5>Laporan Keuangan</h5>
                    <p></p>
                    <a href="laporan.php" class="btn btn-light btn-sm">Lihat Laporan</a>
                </div>
            </div>
        </div>
            <?php endif; ?>

            
           
      
        <div class="mt-5">
            <h3><i class="bi bi-clock-history"></i> Riwayat Transaksi Terbaru</h3>
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $riwayat_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= date('d-m-Y', strtotime($row['transaction_date'])) ?></td>
                        <td><i class="bi bi-credit-card"></i> <?= ucfirst($row['payment_method']) ?></td>
                        <td>Rp <?= number_format($row['total_amount'], 2, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

   
        <div class="mt-5">
            <h3><i class="bi bi-bar-chart-line"></i> Grafik Pemasukan & Pengeluaran</h3>
            <canvas id="financeChart" height="120"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('financeChart').getContext('2d');

        
        const incomeGradient = ctx.createLinearGradient(0, 0, 0, 400);
        incomeGradient.addColorStop(0, '#00c6ff');
        incomeGradient.addColorStop(1, '#0072ff');

        const expenseGradient = ctx.createLinearGradient(0, 0, 0, 400);
        expenseGradient.addColorStop(0, '#f77062');
        expenseGradient.addColorStop(1, '#fe5196');

       
        const whiteGradientBackground = {
            id: 'whiteGradientBackground',
            beforeDraw: (chart) => {
                const ctx = chart.ctx;
                const chartArea = chart.chartArea;
                if (!chartArea) return;

                const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                gradient.addColorStop(0, "#ffffff");
                gradient.addColorStop(1, "#f1f1f1");

                ctx.save();
                ctx.fillStyle = gradient;
                ctx.fillRect(chartArea.left, chartArea.top, chartArea.width, chartArea.height);
                ctx.restore();
            }
        };

        const financeChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pemasukan', 'Pengeluaran'],
                datasets: [{
                    label: 'Jumlah (Rp)',
                    data: [<?= $total_pemasukan ?>, <?= $total_pengeluaran ?>],
                    backgroundColor: [incomeGradient, expenseGradient],
                    borderRadius: 12,
                    barThickness: 80
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1c1f2b',
                        titleColor: '#fff',
                        bodyColor: '#1bffff',
                        callbacks: {
                            label: function(context) {
                                let value = context.raw.toLocaleString("id-ID");
                                return "Rp " + value;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: "#000", font: { weight: "bold" } }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: "#000",
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: "rgba(0,0,0,0.05)"
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutBounce'
                }
            },
            plugins: [whiteGradientBackground]
        });
    </script>
</body>
</html>

<?php
session_start();
require 'koneksi.php';

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date   = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');


$sql_pemasukan_transaksi = "
    SELECT id, total_amount, transaction_date 
    FROM transactions
    WHERE type='penjualan' AND transaction_date BETWEEN '$start_date' AND '$end_date'
";
$result_pemasukan_transaksi = $conn->query($sql_pemasukan_transaksi);

$total_pemasukan = 0;
$pemasukan_transaksi_data = [];
while ($row = $result_pemasukan_transaksi->fetch_assoc()) {
    $pemasukan_transaksi_data[] = $row;
    $total_pemasukan += $row['total_amount'];
}


$sql_pengeluaran = "
    SELECT id, description, amount, expense_date 
    FROM expenses 
    WHERE expense_date BETWEEN '$start_date' AND '$end_date'
";
$result_pengeluaran = $conn->query($sql_pengeluaran);

$total_pengeluaran = 0;
$pengeluaran_data = [];
while ($row = $result_pengeluaran->fetch_assoc()) {
    $pengeluaran_data[] = $row;
    $total_pengeluaran += $row['amount'];
}


$laba_bersih = $total_pemasukan - $total_pengeluaran;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            min-height: 100vh;
        }
        .card-custom {
            border-radius: 15px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        .table thead {
            font-size: 0.95rem;
            text-transform: uppercase;
        }
        .summary-card {
            font-size: 1.1rem;
        }
    </style>
</head>
<body class="p-4">
<div class="container">
    <div class="text-center mb-5 text-white">
        <h2 class="fw-bold"><i class="bi bi-bar-chart-line-fill"></i> Laporan Keuangan</h2>
        <p>Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></p>
    </div>

    
    <div class="card card-custom mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Dari Tanggal:</label>
                    <input type="date" name="start_date" value="<?= $start_date ?>" class="form-control shadow-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Sampai Tanggal:</label>
                    <input type="date" name="end_date" value="<?= $end_date ?>" class="form-control shadow-sm">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 shadow-sm">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

   
    <div class="card card-custom mb-4">
        <div class="card-header bg-success text-white">
            <i class="bi bi-graph-up-arrow"></i> Detail Pemasukan
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-success">
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pemasukan_transaksi_data)) : ?>
                        <?php foreach ($pemasukan_transaksi_data as $t) : ?>
                            <tr>
                                <td><?= $t['transaction_date'] ?></td>
                                <td>Penjualan</td>
                                <td class="text-end"><?= number_format($t['total_amount'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">Tidak ada data pemasukan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="card card-custom mb-4">
        <div class="card-header bg-danger text-white">
            <i class="bi bi-cash-coin"></i> Detail Pengeluaran
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-danger">
                    <tr>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pengeluaran_data)) : ?>
                        <?php foreach ($pengeluaran_data as $e) : ?>
                            <tr>
                                <td><?= $e['expense_date'] ?></td>
                                <td><?= $e['description'] ?></td>
                                <td class="text-end"><?= number_format($e['amount'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">Tidak ada data pengeluaran</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="card card-custom mb-4">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-pie-chart-fill"></i> Ringkasan Keuangan
        </div>
        <div class="card-body summary-card">
            <table class="table table-bordered mb-0">
                <tr>
                    <th>Total Pemasukan</th>
                    <td class="text-success fw-bold text-end">Rp <?= number_format($total_pemasukan, 2, ',', '.') ?></td>
                </tr>
                <tr>
                    <th>Total Pengeluaran</th>
                    <td class="text-danger fw-bold text-end">Rp <?= number_format($total_pengeluaran, 2, ',', '.') ?></td>
                </tr>
                <tr>
                    <th>Laba Bersih</th>
                    <td class="fw-bold text-end <?= ($laba_bersih >= 0) ? 'text-success' : 'text-danger' ?>">
                        Rp <?= number_format($laba_bersih, 2, ',', '.') ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="cetak_laporan.php" target="_blank" class="btn btn-success shadow-sm">
            <i class="bi bi-printer-fill"></i> Cetak PDF
        </a>
        <a href="dashboard.php" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
</body>
</html>

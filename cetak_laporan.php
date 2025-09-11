<?php
include 'koneksi.php';


$riwayat_result = $conn->query("SELECT id, transaction_date, payment_method, total_amount FROM transactions ORDER BY transaction_date DESC");


$pemasukan = $conn->query("SELECT SUM(total_amount) AS total FROM transactions")->fetch_assoc()['total'] ?? 0;
$pengeluaran = $conn->query("SELECT SUM(amount) AS total FROM expenses")->fetch_assoc()['total'] ?? 0;
$laba_bersih = $pemasukan - $pengeluaran;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f9f9f9;
        }
        h2 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }
        .summary-card {
            color: #fff;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .summary-card h5 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: bold;
        }
        .summary-card p {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 500;
        }
        .summary-card i {
            font-size: 2.5rem;
            opacity: 0.85;
        }
        .footer {
            border-top: 2px solid #ddd;
            margin-top: 40px;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #555;
            font-size: 0.9rem;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="p-4">
    <h2>Laporan Keuangan FashionMe</h2>

    
    <table class="table table-bordered table-striped shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $riwayat_result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= date('d-m-Y', strtotime($row['transaction_date'])) ?></td>
                <td><i class="bi bi-credit-card-2-front-fill me-1"></i><?= ucfirst($row['payment_method']) ?></td>
                <td><?= number_format($row['total_amount'], 2, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    
    <div class="row text-center mt-4 g-3">
        <div class="col-md-4">
            <div class="summary-card h-100" style="background: linear-gradient(135deg, #42a5f5, #0d47a1);">
                <div>
                    <h5>Pemasukan</h5>
                    <p>Rp <?= number_format($pemasukan, 2, ',', '.') ?></p>
                </div>
                <i class="bi bi-graph-up-arrow"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card h-100" style="background: linear-gradient(135deg, #ef5350, #b71c1c);">
                <div>
                    <h5>Pengeluaran</h5>
                    <p>Rp <?= number_format($pengeluaran, 2, ',', '.') ?></p>
                </div>
                <i class="bi bi-wallet2"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card h-100" style="background: linear-gradient(135deg, #66bb6a, #1b5e20);">
                <div>
                    <h5>Laba Bersih</h5>
                    <p>Rp <?= number_format($laba_bersih, 2, ',', '.') ?></p>
                </div>
                <i class="bi bi-cash-coin"></i>
            </div>
        </div>
    </div>

    
    <div class="footer">
        <p class="fw-bold mb-0">Dicetak pada: <?= date('d-m-Y H:i') ?></p>
        <p class="text-muted mb-0">© <?= date('Y') ?> FashionMe</p>
    </div>

    
    <div class="text-center mt-3 no-print">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
        </button>
    </div>
</body>
</html>

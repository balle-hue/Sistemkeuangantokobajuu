<?php
include 'koneksi.php';


$sql = "
    SELECT t.id, u.username, t.type, t.description, 
           t.total_amount, t.payment_method, t.transaction_date
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.transaction_date DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #f1f8e9);
            min-height: 100vh;
        }
        .gradient-header {
            background: linear-gradient(90deg, #0072ff, #00c6ff);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn-gradient {
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            color: white;
            border: none;
            transition: 0.3s;
        }
        .btn-gradient:hover {
            opacity: 0.85;
            transform: scale(1.03);
        }
        .card {
            border-radius: 14px;
            overflow: hidden;
        }
        .table thead {
            background: linear-gradient(90deg, #283e51, #485563);
            color: #fff;
        }
        .badge {
            border-radius: 12px;
            padding: 6px 12px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
<div class="container mt-4">


    <div class="d-flex justify-content-between align-items-center mb-4 gradient-header">
        <h2 class="fw-bold m-0">
            <i class="bi bi-cash-coin me-2"></i> Data Transaksi
        </h2>
        <div>
            <a href="tambah_transaksi.php" class="btn btn-gradient me-2">
                <i class="bi bi-plus-circle me-1"></i> Tambah
            </a>
            <a href="dashboard.php" class="btn btn-light">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali
            </a>
        </div>
    </div>

 
    <div class="card shadow border-0">
        <div class="card-body">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th><i class="bi bi-hash"></i> ID</th>
                        <th><i class="bi bi-person-circle"></i> Pengguna</th>
                        <th><i class="bi bi-tags-fill"></i> Jenis</th>
                        <th><i class="bi bi-file-text"></i> Deskripsi</th>
                        <th><i class="bi bi-cash-stack"></i> Total</th>
                        <th><i class="bi bi-credit-card-2-front"></i> Metode</th>
                        <th><i class="bi bi-calendar-event"></i> Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?= $row['id']; ?></td>
                            <td><i class="bi bi-person-fill text-primary me-1"></i> <?= htmlspecialchars($row['username']); ?></td>
                            <td>
                                <?php if ($row['type'] === 'penjualan'): ?>
                                    <span class="badge bg-success"><i class="bi bi-arrow-up-circle me-1"></i> Pemasukan</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['description']); ?></td>
                            <td class="fw-semibold text-success">Rp <?= number_format($row['total_amount'], 2, ',', '.'); ?></td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <i class="bi bi-wallet2 me-1"></i> <?= ucfirst($row['payment_method']); ?>
                                </span>
                            </td>
                            <td><i class="bi bi-clock-history me-1"></i> <?= $row['transaction_date']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada data transaksi</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>

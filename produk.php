<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT role FROM users WHERE id=$user_id")->fetch_assoc();
$role = $user['role'];
$is_admin = ($role === 'admin');


if ($is_admin && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM purchases WHERE product_id = $id");
    $conn->query("DELETE FROM products WHERE id = $id");

    header("Location: produk.php");
    exit;
}



$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Produk - Toko Baju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1d2671, #c33764);
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            max-width: 1000px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0px 6px 25px rgba(0,0,0,0.25);
            background: rgba(255,255,255,0.95);
        }
        h1 {
            font-weight: 700;
            color: #fff;
        }
        table {
            border-radius: 12px;
            overflow: hidden;
        }
        .table thead {
            background: linear-gradient(135deg, #ff512f, #dd2476);
            color: #fff;
        }
        .btn-custom {
            border-radius: 30px;
            padding: 8px 18px;
            font-weight: 500;
        }
        .btn-success {
            background: linear-gradient(135deg, #28a745, #218838);
            border: none;
        }
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
            border: none;
        }
        .btn-danger {
            background: linear-gradient(135deg, #e53935, #b71c1c);
            border: none;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-4">
        <h1><i class="bi bi-box-seam-fill"></i> Data Produk</h1>
        <p class="text-white-50">Kelola semua produk toko baju Anda</p>
    </div>

    <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
            <div>
                <?php if ($is_admin): ?>
                    <a href="pemasukan.php" class="btn btn-success btn-custom">
                        <i class="bi bi-plus-circle"></i> Tambah Produk
                    </a>
                <?php endif; ?>
                <a href="dashboard.php" class="btn btn-secondary btn-custom">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th><i class="bi bi-hash"></i> ID</th>
                        <th><i class="bi bi-tags-fill"></i> Nama Produk</th>
                        <th><i class="bi bi-arrows-expand"></i> Ukuran</th>
                        <th><i class="bi bi-cash-coin"></i> Harga</th>
                        <th><i class="bi bi-box2-heart-fill"></i> Stok</th>
                        <th><i class="bi bi-calendar-event-fill"></i> Dibuat</th>
                        <?php if ($is_admin): ?><th><i class="bi bi-gear-fill"></i> Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['size']) ?></td>
                                <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                                <td><?= $row['stock_quantity'] ?></td>
                                <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                                <?php if ($is_admin): ?>
                                <td>
                                    <a href="produk.php?delete=<?= $row['id'] ?>" 
                                       onclick="return confirm('Yakin ingin menghapus produk ini?')" 
                                       class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash-fill"></i> Hapus
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $is_admin ? 7 : 6 ?>" class="text-center text-muted">
                                <i class="bi bi-emoji-frown"></i> Tidak ada produk
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>

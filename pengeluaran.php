<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $user_id = $_SESSION['user_id'];
    $date = date('Y-m-d');

    $sql = "INSERT INTO expenses (user_id, description, amount, expense_date)
            VALUES ('$user_id', '$description', '$amount', '$date')";
    if ($conn->query($sql)) {
        header("Location: laporan.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengeluaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #2e3192, #1bffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
            padding: 30px;
            max-width: 500px;
            width: 100%;
            background: #fff;
        }
        .card h2 {
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
            color: #2e3192;
        }
        .input-group-text {
            border-radius: 12px 0 0 12px;
            background: #f1f1f1;
            font-size: 18px;
            color: #2e3192;
            border: none;
        }
        .form-control {
            border-radius: 0 12px 12px 0;
            padding: 12px;
            border: 1px solid #ccc;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #2e3192;
            box-shadow: 0 0 6px rgba(46, 49, 146, 0.4);
        }
        .btn-danger {
            background: linear-gradient(135deg, #f77062, #fe5196);
            border: none;
            border-radius: 12px;
            font-weight: bold;
            padding: 10px 20px;
            transition: transform 0.2s;
        }
        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .btn-secondary {
            border-radius: 12px;
            font-weight: bold;
            padding: 10px 20px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2><i class="bi bi-wallet-fill"></i> Tambah Pengeluaran</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-file-text"></i></span>
                    <input type="text" name="description" class="form-control" placeholder="Contoh: Beli bahan kain" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah (Rp)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-cash-stack"></i></span>
                    <input type="number" step="0.01" name="amount" class="form-control" placeholder="Contoh: 50000" required>
                </div>
            </div>
            <div class="d-flex justify-content-between">
                <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
                <button type="submit" class="btn btn-danger"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>

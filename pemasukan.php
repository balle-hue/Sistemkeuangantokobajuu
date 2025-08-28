<?php
session_start();
require 'koneksi.php';

$message = "";
$success = ""; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name']; 
    $quantity = (int)$_POST['quantity'];
    $unit_price = (float)$_POST['unit_price'];
    $total_price = $quantity * $unit_price;
    $user_id = $_SESSION['user_id'];
    $purchase_date = $_POST['purchase_date'];

    
    $cek = $conn->prepare("SELECT id FROM products WHERE name=?");
    $cek->bind_param("s", $product_name);
    $cek->execute();
    $cek->store_result();

    $is_new_product = false;

    if ($cek->num_rows > 0) {
        $cek->bind_result($product_id);
        $cek->fetch();
        $cek->close();
    } else {
        
        $insert_product = $conn->prepare("INSERT INTO products (name, stock_quantity, price) VALUES (?, ?, ?)");
        $insert_product->bind_param("sid", $product_name, $quantity, $unit_price);
        if ($insert_product->execute()) {
            $product_id = $insert_product->insert_id;
            $is_new_product = true; 
        } else {
            $message = "❌ Error saat menambahkan produk baru: " . $insert_product->error;
        }
    }

    if (!$message) {
        $stmt = $conn->prepare("INSERT INTO purchases (product_id, quantity, unit_price, total_price, user_id, purchase_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("idddis", $product_id, $quantity, $unit_price, $total_price, $user_id, $purchase_date);
        
        if ($stmt->execute()) {
           
            if (!$is_new_product) {
                $update = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ?");
                $update->bind_param("ii", $quantity, $product_id);
                $update->execute();
            }

            $success = "✅ Pemasukan berhasil disimpan!";
        } else {
            $message = "❌ Error saat menyimpan pemasukan: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stok Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #9face6);
            min-height: 100vh;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0px 6px 15px rgba(0,0,0,0.15);
        }
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
        }
        .btn-success:hover {
            background: linear-gradient(45deg, #20c997, #28a745);
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center p-4">

<div class="card p-4 w-100" style="max-width: 600px;">
    <h2 class="text-center mb-4"><i class="bi bi-box-seam-fill text-success"></i> Stok Masuk</h2>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label"><i class="bi bi-bag-plus-fill"></i> Nama Produk</label>
            <input type="text" name="product_name" class="form-control" required placeholder="Masukkan nama produk">
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-123"></i> Jumlah</label>
            <input type="number" name="quantity" id="quantity" class="form-control" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-cash-coin"></i> Harga Satuan (Rp)</label>
            <input type="number" name="unit_price" id="unit_price" class="form-control" step="0.01" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-calculator-fill"></i> Total (Rp)</label>
            <input type="number" name="total_price" id="total_price" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-calendar-event-fill"></i> Tanggal</label>
            <input type="date" name="purchase_date" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>

        <div class="d-flex justify-content-between">
            <a href="produk.php" class="btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
            <button type="submit" class="btn btn-success"><i class="bi bi-save-fill"></i> Simpan</button>
        </div>
    </form>
</div>

<script>
const quantityInput = document.getElementById('quantity');
const unitPriceInput = document.getElementById('unit_price');
const totalInput = document.getElementById('total_price');

function updateTotal() {
    const qty = parseFloat(quantityInput.value) || 0;
    const price = parseFloat(unitPriceInput.value) || 0;
    totalInput.value = (qty * price).toFixed(2);
}

quantityInput.addEventListener('input', updateTotal);
unitPriceInput.addEventListener('input', updateTotal);
</script>
</body>
</html>

<?php
session_start();
require 'koneksi.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = ""; 


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id         = (int)$_SESSION['user_id'];
    $type            = 'penjualan';
    $product_id      = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity        = isset($_POST['quantity']) ? max(0, (int)$_POST['quantity']) : 0;
    $description     = isset($_POST['description']) ? trim($_POST['description']) : '';
    $payment_method  = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'cash';
    $transaction_date= isset($_POST['transaction_date']) ? $_POST['transaction_date'] : date('Y-m-d');

   
    if ($product_id <= 0 || $quantity <= 0) {
        $message = "❌ Produk dan jumlah harus diisi dengan benar.";
    } else {
       
        $cek = $conn->prepare("SELECT price, stock_quantity, name FROM products WHERE id=?");
        $cek->bind_param("i", $product_id);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $cek->bind_result($price, $stok_saat_ini, $product_name);
            $cek->fetch();
            $cek->close();

            if ($stok_saat_ini < $quantity) {
                $message = "❌ Stok tidak cukup! Stok tersedia: $stok_saat_ini";
            } else {
                
                $total_amount = (float)$price * (float)$quantity;

                
                $conn->begin_transaction();

               
                $sql = "INSERT INTO transactions (user_id, type, description, total_amount, payment_method, transaction_date)
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("issdss", $user_id, $type, $description, $total_amount, $payment_method, $transaction_date);

                if ($stmt->execute()) {
                   
                    $update = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                    $update->bind_param("ii", $quantity, $product_id);

                    if ($update->execute()) {
                        $conn->commit();
                        header("Location: transaksi.php?success=1");
                        exit;
                    } else {
                        $conn->rollback();
                        $message = "❌ Gagal update stok: " . $conn->error;
                    }
                } else {
                    $conn->rollback();
                    $message = "❌ Error saat menyimpan transaksi: " . $stmt->error;
                }
            }
        } else {
            $cek->close();
            $message = "❌ Produk tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Tambah Penjualan - Sistem Keuangan Toko Baju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 24px;
        }
        .card {
            border-radius: 18px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #2575fc, #6a11cb);
            color: #fff;
            padding: 22px;
            text-align: center;
        }
        .card-header h3 {
            margin: 0;
            font-weight: 700;
        }
        .form-label {
            font-weight: 600;
        }
        .btn-primary {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border: none;
            border-radius: 10px;
            transition: transform .2s, box-shadow .2s, opacity .2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37,117,252,0.35);
            opacity: .95;
        }
        .btn-secondary {
            border-radius: 10px;
        }
        .input-group-text {
            background: #f3f5f9;
            border-radius: 10px 0 0 10px;
            border: 1px solid #e6e8ef;
        }
        .form-control, .form-select {
            border-radius: 0 10px 10px 0;
            border: 1px solid #e6e8ef;
            padding: 12px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 .2rem rgba(106,17,203,.15);
        }
        .badge-price {
            background: #eef4ff;
            color: #2a57e8;
            border: 1px solid #dbe6ff;
            border-radius: 10px;
            padding: .4rem .6rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card col-lg-7 mx-auto">
        <div class="card-header">
            <h3><i class="bi bi-receipt-cutoff me-2"></i>Tambah Penjualan</h3>
        </div>
        <div class="card-body p-4">

            <?php if (!empty($message)): ?>
                <div class="alert alert-danger text-center mb-4"><?= $message; ?></div>
            <?php endif; ?>

            <form method="POST">
                
                <div class="mb-3">
                    <label for="product_id" class="form-label">Produk</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-bag"></i></span>
                        <select name="product_id" id="product_id" class="form-select" required>
                            <option value="" data-price="0">-- Pilih Produk --</option>
                            <?php
                            $result = $conn->query("SELECT id, name, price, stock_quantity FROM products ORDER BY name ASC");
                            while ($row = $result->fetch_assoc()) {
                                $id    = (int)$row['id'];
                                $name  = htmlspecialchars($row['name']);
                                $price = (float)$row['price'];
                                $stok  = (int)$row['stock_quantity'];
                                echo "<option value='{$id}' data-price='{$price}'>$name (Stok: $stok)</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                
                <div class="mb-3">
                    <label for="quantity" class="form-label">Jumlah Terjual</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-123"></i></span>
                        <input type="number" name="quantity" id="quantity" class="form-control" min="1" required>
                    </div>
                </div>

              
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-file-text"></i></span>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Catatan penjualan (opsional)"></textarea>
                    </div>
                </div>

                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="total_amount" class="form-label m-0">Total (Rp)</label>
                        <span id="pricePreview" class="badge badge-price d-none"></span>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-cash-coin"></i></span>
                        <input type="number" step="0.01" name="total_amount" id="total_amount" class="form-control" readonly>
                    </div>
                    <small class="text-muted">Total dihitung otomatis dari harga produk × jumlah. Nilai ini hanya tampilan; server akan menghitung ulang untuk keamanan.</small>
                </div>

               
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Metode Pembayaran</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-wallet2"></i></span>
                        <select name="payment_method" id="payment_method" class="form-select" required>
                            <option value="cash">Cash</option>
                            <option value="non-cash">Non-Cash</option>
                        </select>
                    </div>
                </div>

                
                <div class="mb-4">
                    <label for="transaction_date" class="form-label">Tanggal</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                        <input type="date" name="transaction_date" id="transaction_date" class="form-control" required>
                    </div>
                </div>

                
                <div class="d-flex justify-content-between">
                    <a href="transaksi.php" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save2 me-1"></i> Simpan Penjualan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
const productSelect = document.getElementById('product_id');
const quantityInput = document.getElementById('quantity');
const totalInput    = document.getElementById('total_amount');
const pricePreview  = document.getElementById('pricePreview');
const dateInput     = document.getElementById('transaction_date');


if (!dateInput.value) {
    const today = new Date();
    const y = today.getFullYear();
    const m = String(today.getMonth()+1).padStart(2,'0');
    const d = String(today.getDate()).padStart(2,'0');
    dateInput.value = `${y}-${m}-${d}`;
}

function formatIDR(n) {
    return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n || 0);
}

function updateTotal() {
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    const price   = parseFloat(selectedOption.getAttribute('data-price')) || 0;
    const quantity= parseInt(quantityInput.value) || 0;
    const total   = price * quantity;

    totalInput.value = total.toFixed(2);
    if (price > 0) {
        pricePreview.classList.remove('d-none');
        pricePreview.textContent = `Harga: Rp ${formatIDR(price)}`;
    } else {
        pricePreview.classList.add('d-none');
        pricePreview.textContent = '';
    }
}


productSelect.addEventListener('change', updateTotal);
quantityInput.addEventListener('input', updateTotal);
</script>

</body>
</html>

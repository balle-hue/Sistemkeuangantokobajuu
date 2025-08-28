<div class="sidebar">
    
    <div class="sidebar-logo">
        <img src="okein3.png" alt="Logo Toko Baju">
    </div>

   
    <h3 class="sidebar-title"></i> FashionMe</h3>
    <p>Halo, <?= ucfirst($username) ?></p>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="produk.php"><i class="bi bi-bag-check"></i> Produk</a>
    <a href="transaksi.php"><i class="bi bi-cash-stack"></i> Transaksi</a>
    <?php if ($is_admin): ?>
        <a href="laporan.php"><i class="bi bi-bar-chart-line"></i> Laporan</a>
        <a href="pengguna.php"><i class="bi bi-people"></i> Pengguna</a>
        <a href="pengeluaran.php"><i class="bi bi-wallet2"></i> Pengeluaran</a>
    <?php endif; ?>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<style>
    .sidebar {
        width: 220px;
        min-height: 100vh;
        background: #2c3e50;
        padding: 20px 15px;
        color: #fff;
    }
    .sidebar-logo {
        text-align: center;
        margin-bottom: 15px;
    }
    .sidebar-logo img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .sidebar-title {
        text-align: center;
        margin-bottom: 20px;
        font-weight: 700;
        color:rgb(252, 252, 252); 
        letter-spacing: 1px;
    }
    .sidebar p {
        text-align: center;
        margin-bottom: 25px;
    }
    .sidebar a {
        display: block;
        padding: 10px;
        margin: 5px 0;
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .sidebar a:hover {
        background:rgb(33, 107, 180);
        transform: translateX(5px);
    }
</style>

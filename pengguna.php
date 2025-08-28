<?php
session_start();
require 'koneksi.php';

$message = "";


if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        $message = "✅ Pengguna berhasil ditambahkan.";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: pengguna.php");
    exit;
}


$result = $conn->query("SELECT id, username, role, created_at FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f7f9fc;
            font-family: 'Segoe UI', sans-serif;
        }
        h2 {
            font-weight: 600;
        }
        .card {
            border-radius: 15px;
        }
        .table thead {
            background: linear-gradient(45deg, #007bff, #6610f2);
            color: white;
        }
        .table tbody tr:hover {
            background: #f1f3f5;
            transition: 0.2s;
        }
        .btn {
            border-radius: 10px;
            transition: 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .badge {
            font-size: 0.85rem;
            padding: 6px 10px;
            border-radius: 10px;
        }
        .badge-admin {
            background: linear-gradient(45deg, #ff4d4d, #cc0000);
        }
        .badge-kasir {
            background: linear-gradient(45deg, #28a745, #218838);
        }
    </style>
</head>
<body class="p-4">
<div class="container">


    <div class="text-center mb-4">
        <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
        <h2 class="mt-2">Manajemen Pengguna</h2>
        <p class="text-muted">Kelola akun admin & kasir dengan mudah</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info shadow-sm"><?= $message ?></div>
    <?php endif; ?>


    <div class="d-flex justify-content-between mb-3">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna
        </button>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Dashboard
        </a>
    </div>


    <div class="card shadow-lg">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead>
                    <tr>
                        <th><i class="bi bi-hash"></i> ID</th>
                        <th><i class="bi bi-person-circle"></i> Username</th>
                        <th><i class="bi bi-shield-lock-fill"></i> Role</th>
                        <th><i class="bi bi-calendar-event"></i> Dibuat</th>
                        <th><i class="bi bi-gear"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td class="text-start">
                                <i class="bi bi-person-fill text-primary me-1"></i> <?= $user['username'] ?>
                            </td>
                            <td>
                                <?php if($user['role'] === 'admin'): ?>
                                    <span class="badge badge-admin text-white">
                                        <i class="bi bi-shield-lock me-1"></i> Admin
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-kasir text-white">
                                        <i class="bi bi-person-badge me-1"></i> Kasir
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><i class="bi bi-clock-history me-1"></i> <?= $user['created_at'] ?></td>
                            <td>
                                <a href="pengguna.php?delete=<?= $user['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Hapus pengguna ini?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i> Tambah Pengguna</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="action" value="add">
          <div class="mb-3">
              <label><i class="bi bi-person"></i> Username</label>
              <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
              <label><i class="bi bi-lock"></i> Password</label>
              <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
              <label><i class="bi bi-shield"></i> Role</label>
              <select name="role" class="form-select" required>
                  <option value="admin">👑 Admin</option>
                  <option value="kasir">🛒 Kasir</option>
              </select>
          </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">
            <i class="bi bi-save2-fill"></i> Simpan
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Batal
        </button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

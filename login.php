<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Keuangan Toko Baju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #5563DE, #74ABE2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 25px;
            padding: 70px 40px 50px;
            box-shadow: 0px 10px 35px rgba(0,0,0,0.3);
            width: 420px;
            animation: fadeIn 0.8s ease-in-out;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }
        .login-card h2 {
            text-align: center;
            margin-top: 15px;
            margin-bottom: 30px;
            color: #fff;
            font-weight: 600;
            font-size: 26px;
            letter-spacing: 1px;
        }
        .logo {
            display: block;
            margin: 0 auto 25px;
            width: 170px;   
            height: 170px;  
            object-fit: cover;
            border-radius: 50%;
            border: 6px solid #fff;
            box-shadow: 0 8px 25px rgba(255,255,255,0.4),
                        0 6px 18px rgba(0,0,0,0.3);
        }
        .form-label {
            color: #f5f5f5;
            font-weight: 500;
        }
        .form-control {
            border-radius: 12px;
            padding: 13px;
            border: none;
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.1);
        }
        .btn-primary {
            width: 100%;
            border-radius: 12px;
            padding: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: linear-gradient(90deg, #4452c0, #74ABE2);
            border: none;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #2f3ea7, #5c93d4);
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 16px rgba(0,0,0,0.3);
        }
        .error-message {
            color: #ffcccc;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

    <div class="login-card">
        <img src="okein3.png" alt="Logo Toko Baju" class="logo">

        <h2>Login</h2>
        
        <?php if (isset($_GET['error'])): ?>
            <p class="error-message"><?php echo $_GET['error']; ?></p>
        <?php endif; ?>
        
        <form action="proses_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
            </div>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
    </div>

</body>
</html>

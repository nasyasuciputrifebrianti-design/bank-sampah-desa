<?php
session_start();
require_once 'config.php';

$db = new Database();
$pesan = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $user = $db->login($username);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin.php");
            exit;
        } else {
            header("Location: warga.php");
            exit;
        }
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Bank Sampah Desa</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #198754, #0f5132);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            width: 400px;
            max-width: 92%;
        }

        .login-card {
            border-radius: 12px;
            overflow: hidden;
        }

        .login-title {
            color: #198754;
            font-weight: bold;
        }

        .login-icon {
            font-size: 55px;
            color: #198754;
            margin-bottom: 15px;
        }

        .btn-login {
            background-color: #198754;
            color: white;
        }

        .btn-login:hover {
            background-color: #146c43;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="card shadow login-card">

        <div class="card-body p-4">

            <div class="text-center">

                <i class="fas fa-recycle login-icon"></i>

                <h3 class="login-title">
                    Bank Sampah Desa Karangsalam
                </h3>

                <p class="text-muted">
                    Sistem Informasi Pengelolaan Bank Sampah
                </p>

                <hr>

                <h5 class="mb-4">Silakan Login ke Akun Anda</h5>

            </div>

            <?php if ($pesan != "") { ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php } ?>

            <form action="" method="POST">

                <div class="form-group">
                    <label>Username</label>

                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                        </div>

                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Masukkan username"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>

                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                        </div>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan password"
                               required>
                    </div>
                </div>

                <button type="submit"
                        name="login"
                        class="btn btn-login btn-block">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Login
                </button>

            </form>

        </div>

        <div class="card-footer text-center text-muted">
            <small>Bank Sampah Desa &copy; 2026</small>
        </div>

    </div>

</div>

</body>
</html>

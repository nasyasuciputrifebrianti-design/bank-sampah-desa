<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$pesan = "";

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($nama == "" || $username == "" || $password == "") {
        $pesan = "Semua kolom wajib diisi!";
    } else {
        $data = [
            ':nama' => $nama,
            ':username' => $username,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role' => 'warga'
        ];

        try {
            $db->tambahUser($data);
            $pesan = "Akun warga berhasil ditambahkan!";
        } catch (PDOException $e) {
            $pesan = "Gagal menambahkan akun. Username mungkin sudah digunakan.";
        }
    }
}

$warga = $db->tampilWarga();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Data Warga</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Kelola Data Warga</h2>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH WARGA -->
    <div class="card shadow p-4 mb-4">

        <h4 class="mb-3">Tambah Akun Warga</h4>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Warga</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-success">
                Tambah Warga
            </button>

        </form>
    </div>

    <!-- TABEL DATA WARGA -->
    <div class="card shadow p-4">

        <h4 class="mb-3">Daftar Warga Bank Sampah</h4>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($warga) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($warga as $data): ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($data['nama']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['username']); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada data warga.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <a href="admin.php" class="btn btn-secondary">
            Kembali ke Dashboard
        </a>

    </div>

</div>

</body>
</html>

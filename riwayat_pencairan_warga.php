<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'warga') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$data = $db->riwayatPencairanWarga($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pencairan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2>Riwayat Pencairan Tabungan</h2>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?></p>

        <a href="warga.php" class="btn btn-secondary mb-3">
            Kembali ke Dashboard
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Jumlah Pencairan</th>
                        <th>Tanggal Pencairan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($row['tanggal_pencairan']) ?></td>
                                <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada riwayat pencairan.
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

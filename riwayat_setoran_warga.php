<?php
session_start();
require_once 'config.php';

// Pastikan yang login adalah warga
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'warga') {
    header("Location: login.php");
    exit;
}

$db = new Database();

// Mengambil setoran berdasarkan ID warga yang login
$setoran = $db->tampilSetoranWarga($_SESSION['id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Setoran Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Riwayat Setoran Saya</h3>

<p>
    Selamat datang,
    <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
</p>

<a href="warga.php" class="btn btn-secondary mb-3">
    Kembali ke Dashboard
</a>

<div class="table-responsive">
<table class="table table-bordered table-striped">

    <thead class="table-success">
        <tr>
            <th>No</th>
            <th>Jenis Sampah</th>
            <th>Berat (Kg)</th>
            <th>Harga/Kg</th>
            <th>Total Harga</th>
            <th>Tanggal Setor</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($setoran) > 0) : ?>

            <?php $no = 1; ?>

            <?php foreach ($setoran as $s) : ?>
            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= htmlspecialchars($s['nama_sampah']) ?>
                </td>

                <td><?= htmlspecialchars($s['berat']) ?></td>

                <td>
                    Rp<?= number_format($s['harga_per_kg'], 0, ',', '.') ?>
                </td>

                <td>
                    Rp<?= number_format($s['total_harga'], 0, ',', '.') ?>
                </td>

                <td>
                    <?= htmlspecialchars($s['tanggal_setor']) ?>
                </td>
            </tr>
            <?php endforeach; ?>

        <?php else : ?>

            <tr>
                <td colspan="6" class="text-center">
                    Kamu belum memiliki riwayat setoran.
                </td>
            </tr>

        <?php endif; ?>
    </tbody>

</table>
</div>

</body>
</html>

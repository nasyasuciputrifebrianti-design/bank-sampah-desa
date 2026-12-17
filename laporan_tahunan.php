<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();

$tahun = isset($_GET['tahun'])
    ? (int) $_GET['tahun']
    : (int) date('Y');

$laporan = $db->laporanTahunan($tahun);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tahunan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
@media print {
    button, a {
        display: none !important;
    }

    body {
        background: white !important;
    }

    .card {
        box-shadow: none !important;
    }
}
</style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">

        <h2 class="mb-4">Laporan Tahunan Bank Sampah</h2>

        <form method="GET" class="row mb-4">
            <div class="col-md-8">
                <label class="form-label">Pilih Tahun</label>
                <input type="number" name="tahun"
                       class="form-control"
                       value="<?= htmlspecialchars((string)$tahun) ?>"
                       required>
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    Tampilkan Laporan
                </button>
            </div>
        </form>

        <h4 class="mb-3">Laporan Tahun <?= htmlspecialchars((string)$tahun) ?></h4>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card bg-success text-white p-3">
                    <h5>Total Berat Sampah</h5>
                    <h3><?= number_format($laporan['total_berat'], 2, ',', '.') ?> Kg</h3>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card bg-primary text-white p-3">
                    <h5>Total Nilai Setoran</h5>
                    <h3>Rp <?= number_format($laporan['total_setoran'], 0, ',', '.') ?></h3>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card bg-warning p-3">
                    <h5>Total Pencairan</h5>
                    <h3>Rp <?= number_format($laporan['total_pencairan'], 0, ',', '.') ?></h3>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card bg-info p-3">
                    <h5>Jumlah Transaksi Setoran</h5>
                    <h3><?= $laporan['jumlah_setoran'] ?></h3>
                </div>
            </div>
        </div>

        <p>
            Jumlah Transaksi Pencairan:
            <strong><?= $laporan['jumlah_pencairan'] ?></strong>
        </p>
        <button onclick="window.print()" class="btn btn-success w-100 mb-2">
             Cetak Laporan
</button>

        <a href="admin.php" class="btn btn-secondary w-100">
            Kembali ke Dashboard
        </a>

    </div>
</div>

</body>
</html>

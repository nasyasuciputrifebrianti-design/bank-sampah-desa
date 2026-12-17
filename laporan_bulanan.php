<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();

$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : (int) date('n');
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');

if ($bulan < 1 || $bulan > 12 || $tahun < 2000 || $tahun > 2100) {
    die("Bulan atau tahun tidak valid.");
}

$setoran = $db->laporanSetoranBulanan($bulan, $tahun);
$pencairan = $db->laporanPencairanBulanan($bulan, $tahun);

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Bulanan Bank Sampah</title>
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

        <h2 class="mb-4">Laporan Bulanan Bank Sampah</h2>

        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Pilih Bulan</label>
                <select name="bulan" class="form-select">
                    <?php foreach ($namaBulan as $nomor => $nama): ?>
                        <option value="<?= $nomor ?>"
                            <?= $bulan == $nomor ? 'selected' : '' ?>>
                            <?= $nama ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Pilih Tahun</label>
                <input type="number" name="tahun"
                    class="form-control"
                    value="<?= $tahun ?>" min="2000" max="2100">
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    Tampilkan Laporan
                </button>
            </div>
        </form>

        <h4 class="mb-3">
            Laporan <?= $namaBulan[$bulan] ?> <?= $tahun ?>
        </h4>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="card bg-success text-white p-3">
                    <h5>Total Berat Sampah</h5>
                    <h3><?= number_format($setoran['total_berat'], 2, ',', '.') ?> Kg</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-primary text-white p-3">
                    <h5>Total Nilai Setoran</h5>
                    <h3>Rp <?= number_format($setoran['total_setoran'], 0, ',', '.') ?></h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-warning p-3">
                    <h5>Total Pencairan</h5>
                    <h3>Rp <?= number_format($pencairan['total_pencairan'], 0, ',', '.') ?></h3>
                </div>
            </div>

        </div>

        <hr>

        <h5>Jumlah Transaksi</h5>
        <p>Transaksi Setoran:
            <strong><?= $setoran['jumlah_transaksi'] ?></strong>
        </p>
        <p>Transaksi Pencairan:
            <strong><?= $pencairan['jumlah_transaksi'] ?></strong>
        </p>
        <button onclick="window.print()" class="btn btn-success w-100 mb-2">
    Cetak Laporan
</button>

        <a href="admin.php" class="btn btn-secondary w-100 mt-3">
            Kembali ke Dashboard
        </a>

    </div>
</div>

</body>
</html>

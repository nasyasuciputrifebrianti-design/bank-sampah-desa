<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'warga') {
    header("Location: login.php");
    exit;
}

require_once 'config.php';

$db = new Database();

$saldo = $db->hitungSaldoWarga($_SESSION['id']);
$totalBerat = $db->totalBeratWarga($_SESSION['id']);
$totalUangSetoran = $db->totalSetoranWarga($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Warga - Bank Sampah Desa</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="nav-link">
                    <i class="fas fa-user"></i> Warga
                </span>
            </li>
        </ul>
    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-success elevation-4">

        <a href="warga.php" class="brand-link">
            <i class="fas fa-recycle ml-3 mr-2"></i>
            <span class="brand-text font-weight-light">
                Bank Sampah Desa Karangsalam
            </span>
        </a>

        <div class="sidebar">

            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>
                <div class="info">
                    <span class="d-block text-white">
                        <?= htmlspecialchars($_SESSION['nama']); ?>
                    </span>
                    <small class="text-light">Warga</small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview" role="menu">

                    <li class="nav-item">
                        <a href="warga.php" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">TABUNGAN SAYA</li>

                    <li class="nav-item">
                        <a href="riwayat_setoran_warga.php" class="nav-link">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat Setoran</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="riwayat_pencairan_warga.php" class="nav-link">
                            <i class="nav-icon fas fa-money-bill-wave"></i>
                            <p>Riwayat Pencairan</p>
                        </a>
                    </li>

                    <li class="nav-header">INFORMASI</li>

                    <li class="nav-item">
                        <a href="jadwal_warga.php" class="nav-link">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Jadwal Pengumpulan</p>
                        </a>
                    </li>

                    <li class="nav-header">AKUN</li>

                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <h1>Dashboard Warga</h1>

                <p class="text-muted">
                    Selamat datang,
                    <?= htmlspecialchars($_SESSION['nama']); ?>!
                    <br>
                    Berikut informasi tabungan Bank Sampah Anda.
                </p>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <div class="row">

                    <!-- SALDO -->
                    <div class="col-lg-4 col-12">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>Rp <?= number_format($saldo, 0, ',', '.') ?></h3>
                                <p>Saldo Tabungan Saya</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <a href="riwayat_pencairan_warga.php" class="small-box-footer">
                                Riwayat Pencairan
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- TOTAL BERAT -->
                    <div class="col-lg-4 col-12">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?= number_format($totalBerat, 2, ',', '.') ?> Kg</h3>
                                <p>Total Berat Sampah</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-recycle"></i>
                            </div>
                            <a href="riwayat_setoran_warga.php" class="small-box-footer">
                                Riwayat Setoran
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- TOTAL UANG -->
                    <div class="col-lg-4 col-12">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>Rp <?= number_format($totalUangSetoran, 0, ',', '.') ?></h3>
                                <p>Total Uang Hasil Setoran</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <a href="riwayat_setoran_warga.php" class="small-box-footer">
                                Lihat Setoran
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- INFORMASI -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle mr-2"></i>
                            Informasi Bank Sampah
                        </h3>
                    </div>

                    <div class="card-body">
                        Selamat datang di Sistem Informasi Bank Sampah Desa.
                        Pantau saldo, riwayat setoran, riwayat pencairan,
                        dan jadwal pengumpulan sampah melalui menu di sebelah kiri.
                    </div>
                </div>

            </div>
        </section>
    </div>

    <!-- FOOTER -->
    <footer class="main-footer">
        <strong>Bank Sampah Desa Karangsalam</strong>
        <div class="float-right d-none d-sm-inline-block">
            Sistem Informasi Pengelolaan Bank Sampah
        </div>
    </footer>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>

<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Bank Sampah Desa</title>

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
                    <i class="fas fa-user-shield"></i>
                    Administrator
                </span>
            </li>
        </ul>
    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-success elevation-4">

        <a href="admin.php" class="brand-link">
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
                    <small class="text-light">Administrator</small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview" role="menu">

                    <li class="nav-item">
                        <a href="admin.php" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA WARGA</li>

                    <li class="nav-item">
    <a href="kelola_warga.php" class="nav-link">
        <i class="nav-icon fas fa-users"></i>
        <p>Kelola Data Warga</p>
    </a>
</li>

                    <li class="nav-header">PENGELOLAAN SAMPAH</li>

                    <li class="nav-item">
    <a href="kelola_sampah.php" class="nav-link">
        <i class="nav-icon fas fa-recycle"></i>
        <p>Kelola Jenis Sampah</p>
    </a>
</li>
                   <li class="nav-item">
                        <a href="input_setoran.php" class="nav-link">
                            <i class="nav-icon fas fa-weight"></i>
                            <p>Input Setoran</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="pencairan_admin.php" class="nav-link">
                            <i class="nav-icon fas fa-money-bill-wave"></i>
                            <p>Input Pencairan</p>
                         </a>
                    </li>
   

                    <li class="nav-header">JADWAL DAN PENCAIRAN</li>

                    <li class="nav-item">
                        <a href="kelola_setoran_jadwal.php" class="nav-link">
                            <i class="nav-icon fas fa-recycle"></i>
                            <p>Kelola Setoran dan Jadwal</p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="riwayat_pencairan_admin.php" class="nav-link">
                            <i class="nav-icon fas fa-money-bill-wave"></i>
                            <p>Riwayat Pencairan</p>
                        </a>
                    </li>

                    <li class="nav-header">LAPORAN</li>

                    <li class="nav-item">
                        <a href="laporan_bulanan.php" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Laporan Bulanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="laporan_tahunan.php" class="nav-link">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Laporan Tahunan</p>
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
                <h1 class="m-0">Dashboard Admin</h1>
                <p class="text-muted mt-2">
                    Selamat datang,
                    <?= htmlspecialchars($_SESSION['nama']); ?>!
                    <br>
                    Sistem Informasi Pengelolaan Bank Sampah Desa.
                </p>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <div class="row">

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h4>Data Warga</h4>
                                <p>Kelola akun warga</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <a href="kelola_warga.php" class="small-box-footer">
                                Buka Menu <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h4>Jenis Sampah</h4>
                                <p>Kelola jenis dan harga</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-recycle"></i>
                            </div>
                            <a href="kelola_sampah.php" class="small-box-footer">
                                Buka Menu <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                           <div class="inner">
                                <h4 style="color: white !important;">Jadwal</h4>
                                <p style="color: white !important;">Pengumpulan sampah</p>
                           </div>
                           <div class="icon">
                                 <i class="fas fa-calendar-alt"></i>
                           </div>
                           <a href="kelola_setoran_jadwal.php"
                              class="small-box-footer"
                              style="color: white !important;">
                              Buka Menu
                              <i class="fas fa-arrow-circle-right"></i>
                           </a>
                       </div>
                   </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h4>Laporan</h4>
                                <p>Bulanan dan tahunan</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <a href="laporan_bulanan.php" class="small-box-footer">
                                Buka Menu <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle mr-2"></i>
                            Informasi Sistem
                        </h3>
                    </div>

                    <div class="card-body">
                        Selamat bekerja! Gunakan menu di sebelah kiri
                        untuk mengelola data Bank Sampah Desa.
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

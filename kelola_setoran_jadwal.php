
<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$pesan = "";

// Proses tambah jadwal
if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $lokasi = $_POST['lokasi'];
    $keterangan = $_POST['keterangan'];

    if ($db->tambahJadwal($tanggal, $waktu, $lokasi, $keterangan)) {
        $pesan = "Jadwal berhasil ditambahkan!";
    } else {
        $pesan = "Jadwal gagal ditambahkan.";
    }
}

// Ambil data setoran dan jadwal
$setoran = $db->tampilSemuaSetoran();
$jadwal = $db->tampilJadwal();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Setoran dan Jadwal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <h2 class="mb-4">Kelola Setoran dan Jadwal</h2>

    <a href="admin.php" class="btn btn-secondary mb-4">
        Kembali ke Dashboard
    </a>

    <!-- BAGIAN 1: RIWAYAT SETORAN -->
    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Riwayat Setoran Sampah</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Nama Warga</th>
                            <th>Jenis Sampah</th>
                            <th>Berat (Kg)</th>
                            <th>Harga/Kg</th>
                            <th>Total Harga</th>
                            <th>Tanggal Setor</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($setoran) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($setoran as $s): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($s['nama']) ?></td>
                                    <td><?= htmlspecialchars($s['nama_sampah']) ?></td>
                                    <td><?= htmlspecialchars($s['berat']) ?></td>
                                    <td>
                                        Rp<?= number_format($s['harga_per_kg'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        Rp<?= number_format($s['total_harga'], 0, ',', '.') ?>
                                    </td>
                                    <td><?= htmlspecialchars($s['tanggal_setor']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data setoran.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- BAGIAN 2: TAMBAH JADWAL -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Jadwal Pengumpulan Sampah</h4>
        </div>

        <div class="card-body">

            <?php if ($pesan != ""): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal"
                       class="form-control mb-3" required>

                <label class="form-label">Waktu</label>
                <input type="time" name="waktu"
                       class="form-control mb-3" required>

                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi"
                       class="form-control mb-3" required>

                <label class="form-label">Keterangan</label>
                <textarea name="keterangan"
                          class="form-control mb-3"></textarea>

                <button type="submit" name="simpan"
                        class="btn btn-primary">
                    Simpan Jadwal
                </button>

            </form>
        </div>
    </div>


    <!-- BAGIAN 3: DATA JADWAL -->
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Data Jadwal Pengumpulan Sampah</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($jadwal) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($jadwal as $j): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($j['tanggal']) ?></td>
                                    <td><?= htmlspecialchars($j['waktu']) ?></td>
                                    <td><?= htmlspecialchars($j['lokasi']) ?></td>
                                    <td><?= htmlspecialchars($j['keterangan'] ?? '') ?></td>
                                    <td>
                                        <a href="edit_jadwal.php?id=<?= $j['id'] ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <a href="hapus_jadwal.php?id=<?= $j['id'] ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada jadwal pengumpulan sampah.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>

</body>
</html>

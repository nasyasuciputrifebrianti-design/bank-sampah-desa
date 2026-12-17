<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID jadwal tidak valid.");
}

$jadwal = $db->ambilJadwal($id);

if (!$jadwal) {
    die("Jadwal tidak ditemukan.");
}

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $lokasi = $_POST['lokasi'];
    $keterangan = $_POST['keterangan'];

    if ($db->ubahJadwal($id, $tanggal, $waktu, $lokasi, $keterangan)) {
        header("Location: kelola_setoran_jadwal.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <a href="hapus_jadwal.php?id=<?= $row['id']; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
   Hapus
</a>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2>Edit Jadwal Pengumpulan Sampah</h2>

        <form method="POST">

            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal"
                class="form-control mb-3"
                value="<?= htmlspecialchars($jadwal['tanggal']) ?>"
                required>

            <label class="form-label">Waktu</label>
            <input type="time" name="waktu"
                class="form-control mb-3"
                value="<?= htmlspecialchars($jadwal['waktu']) ?>"
                required>

            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi"
                class="form-control mb-3"
                value="<?= htmlspecialchars($jadwal['lokasi']) ?>"
                required>

            <label class="form-label">Keterangan</label>
            <textarea name="keterangan"
                class="form-control mb-3"><?= htmlspecialchars($jadwal['keterangan'] ?? '') ?></textarea>

            <button type="submit" name="simpan"
                class="btn btn-primary">Simpan Perubahan</button>

            <a href="kelola_setoran_jadwal.php" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

</body>
</html>

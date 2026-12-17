<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID sampah tidak ditemukan.");
}

$sampah = $db->ambilSampah($id);

if (!$sampah) {
    die("Data sampah tidak ditemukan.");
}

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_sampah'];
    $harga = $_POST['harga_per_kg'];

    $db->editJenisSampah($id, $nama, $harga);

    header("Location: kelola_sampah.php?pesan=berhasil");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Jenis Sampah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Edit Jenis Sampah</h3>

<form method="POST">
    <label>Nama Sampah</label>
    <input type="text" name="nama_sampah"
           class="form-control mb-3"
           value="<?= htmlspecialchars($sampah['nama_sampah']) ?>"
           required>

    <label>Harga per Kg</label>
    <input type="number" name="harga_per_kg"
           class="form-control mb-3"
           value="<?= htmlspecialchars($sampah['harga_per_kg']) ?>"
           min="0" required>

    <button type="submit" name="simpan" class="btn btn-primary">
        Simpan Perubahan
    </button>

    <a href="kelola_sampah.php" class="btn btn-secondary">
    Kembali
</a>
    </a>
</form>

</body>
</html>
<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

$db = new Database();
$warga = $db->tampilWarga();
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = (int) $_POST['user_id'];
    $jumlah = (float) $_POST['jumlah'];
    $tanggal = $_POST['tanggal_pencairan'];
    $keterangan = trim($_POST['keterangan']);

    $saldo = (float) $db->hitungSaldoWarga($user_id);

    if ($jumlah <= 0) {
        $pesan = "Jumlah pencairan harus lebih dari nol.";
    } elseif ($jumlah > $saldo) {
        $pesan = "Pencairan melebihi saldo warga!";
    } else {
        $berhasil = $db->tambahPencairan(
            $user_id,
            $jumlah,
            $tanggal,
            $keterangan
        );

        if ($berhasil) {
            $pesan = "Data pencairan berhasil disimpan!";
        } else {
            $pesan = "Data pencairan gagal disimpan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Pencairan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">Input Pencairan Tabungan Warga</h2>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Warga</label>
                <select name="user_id" class="form-select" required>
                    <option value="">Pilih Warga</option>

                    <?php foreach ($warga as $orang): ?>
                        <option value="<?= $orang['id']; ?>">
                            <?= htmlspecialchars($orang['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Pencairan (Rp)</label>
                <input type="number" name="jumlah"
                       class="form-control" min="1" step="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pencairan</label>
                <input type="date" name="tanggal_pencairan"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan"
                          class="form-control"></textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Simpan Pencairan
            </button>

            <a href="admin.php" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

</body>
</html>

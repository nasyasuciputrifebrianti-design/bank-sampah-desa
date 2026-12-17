<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$data = $db->ambilPencairan($id);

if (!$data) {
    die("Data pencairan tidak ditemukan!");
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jumlah = (float) $_POST['jumlah'];
    $tanggal = $_POST['tanggal_pencairan'];
    $keterangan = trim($_POST['keterangan']);

    if ($jumlah <= 0) {
        $pesan = "Jumlah pencairan harus lebih dari nol.";
    } else {
        $saldoSetoran = (float) $db->totalSetoranWarga($data['user_id']);
        $totalPencairanLain = (float) $db->totalPencairanWarga($data['user_id']) - (float) $data['jumlah'];

        if ($jumlah > ($saldoSetoran - $totalPencairanLain)) {
            $pesan = "Jumlah pencairan melebihi saldo yang tersedia!";
        } else {
            $berhasil = $db->editPencairan(
                $id,
                $jumlah,
                $tanggal,
                $keterangan
            );

            if ($berhasil) {
                header("Location: riwayat_pencairan_admin.php");
                exit;
            } else {
                $pesan = "Data pencairan gagal diperbarui.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pencairan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">Edit Data Pencairan</h2>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Warga</label>
                <input type="text" class="form-control"
                    value="<?= htmlspecialchars($data['nama'] ?? ''); ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Pencairan (Rp)</label>
                <input type="number" name="jumlah"
                    class="form-control" min="1" step="1"
                    value="<?= htmlspecialchars($data['jumlah']); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pencairan</label>
                <input type="date" name="tanggal_pencairan"
                    class="form-control"
                    value="<?= htmlspecialchars($data['tanggal_pencairan']); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control"><?= htmlspecialchars($data['keterangan'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Simpan Perubahan
            </button>

            <a href="riwayat_pencairan_admin.php" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

</body>
</html>

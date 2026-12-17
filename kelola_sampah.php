<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$pesan = "";

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_sampah']);
    $harga = (int) $_POST['harga_per_kg'];

    if ($nama !== "" && $harga > 0) {
        $db->tambahJenisSampah($nama, $harga);
        $pesan = "Jenis sampah berhasil ditambahkan!";
    } else {
        $pesan = "Nama dan harga harus diisi dengan benar.";
    }
}

$sampah = $db->tampilSemuaSampah();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jenis Sampah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4 mb-4">
        <h3 class="mb-3">Kelola Jenis Sampah</h3>

        <?php if ($pesan != "") { ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php } ?>

        <form method="POST">
            <label class="form-label">Nama Sampah</label>
            <input type="text" name="nama_sampah"
                   class="form-control mb-3" required>

            <label class="form-label">Harga per Kg (Rp)</label>
            <input type="number" name="harga_per_kg"
                   class="form-control mb-3" min="1" required>

            <button type="submit" name="simpan"
                    class="btn btn-success">
                Simpan Jenis Sampah
            </button>
        </form>
    </div>

    <div class="card shadow p-4">
        <h3 class="mb-3">Daftar Jenis Sampah</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Sampah</th>
                        <th>Harga per Kg</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    <?php foreach ($sampah as $item) { ?>
                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($item['nama_sampah']); ?>
                        </td>

                        <td>
                            Rp <?= number_format($item['harga_per_kg'], 0, ',', '.'); ?>
                        </td>

                        <td>
                            <a href="edit_sampah.php?id=<?= $item['id']; ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="hapus_sampah.php?id=<?= $item['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if (count($sampah) == 0) { ?>
                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada data jenis sampah.
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="/Bank_sampah/admin.php" class="btn btn-secondary">
          Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>

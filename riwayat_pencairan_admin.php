<?php
session_start();
require_once 'config.php';

// Pastikan hanya admin yang bisa membuka halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$data = $db->tampilRiwayatPencairanAdmin();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Pencairan Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">Riwayat Pencairan Tabungan Warga</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Warga</th>
                        <th>Jumlah Pencairan</th>
                        <th>Tanggal Pencairan</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td>Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                                <td><?= htmlspecialchars($row['tanggal_pencairan']); ?></td>
                                <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                <td>
    <a href="edit_pencairan.php?id=<?= $row['id']; ?>"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <a href="hapus_pencairan.php?id=<?= $row['id']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin menghapus pencairan ini?')">
        Hapus
    </a>
</td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data pencairan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="admin.php" class="btn btn-secondary w-100">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>

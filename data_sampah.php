<?php
require_once 'config.php';

$db = new Database();
$data = $db->tampilJenisSampah();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Jenis Sampah</title>
</head>
<body>

    <h2>Daftar Jenis Sampah</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama Sampah</th>
            <th>Harga per Kg</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach ($data as $sampah) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($sampah['nama_sampah']); ?></td>
            <td>Rp <?= number_format($sampah['harga_per_kg'], 0, ',', '.'); ?></td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>

<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();

$warga = $db->tampilWarga();
$sampah = $db->tampilJenisSampah();

$pesan = "";

if (isset($_POST['simpan'])) {
    $user_id = $_POST['user_id'];
    $jenis_sampah_id = $_POST['jenis_sampah_id'];
    $berat = (float) $_POST['berat'];
    $tanggal = $_POST['tanggal_setor'];

    if ($berat <= 0) {
        $pesan = "Berat sampah harus lebih dari 0 kg.";
    } else {
        $hasil = $db->tambahSetoran(
            $user_id,
            $jenis_sampah_id,
            $berat,
            $tanggal
        );

        if ($hasil) {
            $pesan = "Setoran berhasil disimpan!";
        } else {
            $pesan = "Setoran gagal disimpan.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Setoran Sampah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Input Setoran Sampah Warga</h3>

<?php if ($pesan != "") : ?>
    <div class="alert alert-info">
        <?= htmlspecialchars($pesan) ?>
    </div>
<?php endif; ?>

<form method="POST">

    <label class="form-label">Nama Warga</label>
    <select name="user_id" class="form-select mb-3" required>
        <option value="">Pilih Warga</option>

        <?php foreach ($warga as $w) : ?>
            <option value="<?= $w['id'] ?>">
                <?= htmlspecialchars($w['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label class="form-label">Jenis Sampah</label>
<select name="jenis_sampah_id" id="jenis_sampah_id"
        class="form-select mb-3" required>

    <option value="">Pilih Jenis Sampah</option>

    <?php foreach ($sampah as $s) : ?>
        <option value="<?= $s['id'] ?>"
                data-harga="<?= $s['harga_per_kg'] ?>">
            <?= htmlspecialchars($s['nama_sampah']) ?>
        </option>
    <?php endforeach; ?>

</select>
<label class="form-label">Harga per Kg</label>
<input type="text" id="harga" class="form-control mb-3"
       readonly value="Rp0">

<label class="form-label">Total Harga</label>
<input type="text" id="total_harga"
       class="form-control mb-3"
       readonly value="Rp0">

    <label class="form-label">Berat Sampah (Kg)</label>
    <input type="number" name="berat" id="berat"
       class="form-control mb-3"
       step="0.01" min="0.01" required>

    <label class="form-label">Tanggal Setoran</label>
    <input type="date" name="tanggal_setor"
           class="form-control mb-3"
           value="<?= date('Y-m-d') ?>" required>

    <button type="submit" name="simpan"
            class="btn btn-primary">
        Simpan Setoran
    </button>

    <a href="admin.php" class="btn btn-secondary">
        Kembali
    </a>

</form>
<script>
const jenisSampah = document.getElementById('jenis_sampah_id');
const berat = document.getElementById('berat');
const harga = document.getElementById('harga');
const totalHarga = document.getElementById('total_harga');

function hitungTotal() {

    const pilihan = jenisSampah.options[jenisSampah.selectedIndex];

    const hargaPerKg = Number(pilihan.dataset.harga) || 0;
    const jumlahBerat = Number(berat.value) || 0;

    const total = hargaPerKg * jumlahBerat;

    harga.value = 'Rp' + hargaPerKg.toLocaleString('id-ID');
    totalHarga.value = 'Rp' + total.toLocaleString('id-ID');
}

jenisSampah.addEventListener('change', hitungTotal);
berat.addEventListener('input', hitungTotal);
</script>

</body>
</html>

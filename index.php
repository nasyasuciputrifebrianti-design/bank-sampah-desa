<?php

$nama = "Budi";
$tabungan = 32000;

echo "Nama Warga: " . $nama;
echo "<br>";
echo "Total Tabungan: Rp" . $tabungan;
echo "<br><br>";

if ($tabungan > 0) {
    echo "Warga sudah memiliki tabungan.";
} else {
    echo "Warga belum memiliki tabungan.";
}

?>

<?php

for ($i = 1; $i <= 5; $i++) {
    echo "Setoran ke-" . $i;
    echo "<br>";
}

?>


<?php
if (isset($_POST['kirim'])) {
    $nama = $_POST['nama'];
    $berat = $_POST['berat'];

    echo "Nama Warga: " . htmlspecialchars($nama);
    echo "<br>";
    echo "Berat Sampah: " . htmlspecialchars($berat) . " Kg";
}
?>

<h2>Form Setoran Bank Sampah</h2>

<form method="POST">
    Nama Warga:
    <input type="text" name="nama" required>
    <br><br>

    Berat Sampah (Kg):
    <input type="number" name="berat" required>
    <br><br>

    <button type="submit" name="kirim">
        Simpan Data
    </button>
</form>

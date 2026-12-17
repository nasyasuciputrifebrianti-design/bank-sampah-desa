<?php

class Database {
    private $db;

    public function __construct() {
       $servername = "localhost";
       $username = "USERNAME_DATABASE";
       $password = "PASSWORD_DATABASE";
       $dbname = "bank_sampah";
       $port = "3306";

        try {
            $this->db = new PDO(
                "mysql:host=$servername;port=$port;dbname=$dbname",config.php
                $username,
                $password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }
    public function tampilJenisSampah() {
    $query = $this->db->query(
        "SELECT * FROM jenis_sampah"
    );

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

public function login($username) {
    $query = $this->db->prepare(
        "SELECT * FROM users WHERE username = :username"
    );

    $query->execute([
        ':username' => $username
    ]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

public function tambahUser($data) {
    $sql = "INSERT INTO users (nama, username, password, role)
            VALUES (:nama, :username, :password, :role)";

    $query = $this->db->prepare($sql);
    return $query->execute($data);
}

public function tampilWarga() {
    $query = $this->db->prepare(
        "SELECT * FROM users WHERE role = 'warga' ORDER BY id DESC"
    );

    $query->execute();

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

public function tambahJenisSampah($nama, $harga) {
    $sql = "INSERT INTO jenis_sampah (nama_sampah, harga_per_kg)
            VALUES (:nama, :harga)";

    $query = $this->db->prepare($sql);

    return $query->execute([
        ':nama' => $nama,
        ':harga' => $harga
    ]);
}

public function tampilSemuaSampah() {
    $query = $this->db->query(
        "SELECT * FROM jenis_sampah ORDER BY id DESC"
    );

    return $query->fetchAll(PDO::FETCH_ASSOC);
}
public function ambilSampah($id) {
    $query = $this->db->prepare(
        "SELECT * FROM jenis_sampah WHERE id = ?"
    );
    $query->execute([$id]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

public function editJenisSampah($id, $nama, $harga) {
    $query = $this->db->prepare(
        "UPDATE jenis_sampah
         SET nama_sampah = ?, harga_per_kg = ?
         WHERE id = ?"
    );

    return $query->execute([$nama, $harga, $id]);
}
public function hapusJenisSampah($id) {
    $cek = $this->db->prepare(
        "SELECT COUNT(*) FROM setoran WHERE jenis_sampah_id = ?"
    );
    $cek->execute([$id]);

    if ($cek->fetchColumn() > 0) {
        return false;
    }

    $query = $this->db->prepare(
        "DELETE FROM jenis_sampah WHERE id = ?"
    );

    return $query->execute([$id]);
}
public function tambahSetoran($user_id, $jenis_sampah_id, $berat, $tanggal) {

    // Mengambil harga jenis sampah
    $query = $this->db->prepare(
        "SELECT harga_per_kg FROM jenis_sampah WHERE id = ?"
    );
    $query->execute([$jenis_sampah_id]);

    $data = $query->fetch(PDO::FETCH_ASSOC);

    if (!$data || $berat <= 0) {
        return false;
    }

    $harga = $data['harga_per_kg'];
    $total = $berat * $harga;

    // Menyimpan data setoran
    $sql = $this->db->prepare(
        "INSERT INTO setoran
        (user_id, jenis_sampah_id, berat, harga_per_kg, total_harga, tanggal_setor)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    return $sql->execute([
        $user_id,
        $jenis_sampah_id,
        $berat,
        $harga,
        $total,
        $tanggal
    ]);
}
public function tampilSemuaSetoran() {
    $query = $this->db->query("
        SELECT
            setoran.*,
            users.nama,
            jenis_sampah.nama_sampah
        FROM setoran
        INNER JOIN users
            ON setoran.user_id = users.id
        INNER JOIN jenis_sampah
            ON setoran.jenis_sampah_id = jenis_sampah.id
        ORDER BY setoran.tanggal_setor DESC
    ");

    return $query->fetchAll(PDO::FETCH_ASSOC);
}
public function tampilSetoranWarga($user_id) {
    $query = $this->db->prepare("
        SELECT
            setoran.*,
            jenis_sampah.nama_sampah
        FROM setoran
        INNER JOIN jenis_sampah
            ON setoran.jenis_sampah_id = jenis_sampah.id
        WHERE setoran.user_id = ?
        ORDER BY setoran.tanggal_setor DESC
    ");

    $query->execute([$user_id]);

    return $query->fetchAll(PDO::FETCH_ASSOC);
}
public function totalSetoranWarga($userId) {
    $query = $this->db->prepare(
        "SELECT COALESCE(SUM(total_harga), 0)
         FROM setoran WHERE user_id = ?"
    );

    $query->execute([$userId]);
    return $query->fetchColumn();
}
public function totalBeratWarga($userId) {
    $query = $this->db->prepare(
        "SELECT COALESCE(SUM(berat), 0)
         FROM setoran
         WHERE user_id = ?"
    );

    $query->execute([$userId]);
    return $query->fetchColumn();
}

public function totalPencairanWarga($userId) {
    $query = $this->db->prepare(
        "SELECT COALESCE(SUM(jumlah), 0)
         FROM pencairan WHERE user_id = ?"
    );

    $query->execute([$userId]);
    return $query->fetchColumn();
}
public function riwayatPencairanWarga($user_id) {
    $query = $this->db->prepare("
        SELECT * FROM pencairan
        WHERE user_id = ?
        ORDER BY tanggal_pencairan DESC
    ");

    $query->execute([$user_id]);

    return $query->fetchAll(PDO::FETCH_ASSOC);
}
public function tampilJadwal() {
    $query = $this->db->query(
        "SELECT * FROM jadwal ORDER BY tanggal DESC"
    );

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

public function ambilJadwal($id) {
    $query = $this->db->prepare(
        "SELECT * FROM jadwal WHERE id = ?"
    );

    $query->execute([$id]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

public function ubahJadwal($id, $tanggal, $waktu, $lokasi, $keterangan) {
    $query = $this->db->prepare(
        "UPDATE jadwal
         SET tanggal = ?, waktu = ?, lokasi = ?, keterangan = ?
         WHERE id = ?"
    );

    return $query->execute([
        $tanggal,
        $waktu,
        $lokasi,
        $keterangan,
        $id
    ]);
}
public function tambahJadwal($tanggal, $waktu, $lokasi, $keterangan) {
    $query = "INSERT INTO jadwal
              (tanggal, waktu, lokasi, keterangan)
              VALUES (?, ?, ?, ?)";

    $stmt = $this->db->prepare($query);

    return $stmt->execute([
        $tanggal,
        $waktu,
        $lokasi,
        $keterangan
    ]);
}
public function hapusJadwal($id) {
    $query = $this->db->prepare(
        "DELETE FROM jadwal WHERE id = ?"
    );

    return $query->execute([$id]);
}

public function hitungSaldoWarga($user_id) {
    $query = $this->db->prepare("
        SELECT
        COALESCE((SELECT SUM(total_harga)
        FROM setoran WHERE user_id = ?), 0)
        -
        COALESCE((SELECT SUM(jumlah)
        FROM pencairan WHERE user_id = ?), 0)
        AS saldo
    ");

    $query->execute([$user_id, $user_id]);

    return $query->fetchColumn();
}

public function tambahPencairan($user_id, $jumlah, $tanggal, $keterangan) {
    $query = $this->db->prepare("
        INSERT INTO pencairan
        (user_id, jumlah, tanggal_pencairan, keterangan)
        VALUES (?, ?, ?, ?)
    ");

    return $query->execute([
        $user_id,
        $jumlah,
        $tanggal,
        $keterangan
    ]);
}

public function tampilRiwayatPencairanAdmin() {
    $query = $this->db->query("
        SELECT pencairan.*, users.nama
        FROM pencairan
        JOIN users ON pencairan.user_id = users.id
        ORDER BY pencairan.id DESC
    ");

    return $query->fetchAll(PDO::FETCH_ASSOC);
}


public function ambilPencairan($id) {
    $query = $this->db->prepare("
        SELECT pencairan.*, users.nama
        FROM pencairan
        INNER JOIN users
            ON pencairan.user_id = users.id
        WHERE pencairan.id = ?
    ");

    $query->execute([$id]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

public function editPencairan($id, $jumlah, $tanggal, $keterangan) {
    $query = $this->db->prepare("
        UPDATE pencairan
        SET jumlah = ?, tanggal_pencairan = ?, keterangan = ?
        WHERE id = ?
    ");

    return $query->execute([
        $jumlah,
        $tanggal,
        $keterangan,
        $id
    ]);
}

public function hapusPencairan($id) {
    $query = $this->db->prepare(
        "DELETE FROM pencairan WHERE id = ?"
    );

    return $query->execute([$id]);
}

public function laporanSetoranBulanan($bulan, $tahun) {
    $query = $this->db->prepare("
        SELECT
            COUNT(*) AS jumlah_transaksi,
            COALESCE(SUM(berat), 0) AS total_berat,
            COALESCE(SUM(total_harga), 0) AS total_setoran
        FROM setoran
        WHERE MONTH(tanggal_setor) = ?
        AND YEAR(tanggal_setor) = ?
    ");

    $query->execute([$bulan, $tahun]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

public function laporanPencairanBulanan($bulan, $tahun) {
    $query = $this->db->prepare("
        SELECT
            COUNT(*) AS jumlah_transaksi,
            COALESCE(SUM(jumlah), 0) AS total_pencairan
        FROM pencairan
        WHERE MONTH(tanggal_pencairan) = ?
        AND YEAR(tanggal_pencairan) = ?
    ");

    $query->execute([$bulan, $tahun]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

public function laporanTahunan($tahun) {
    $query = $this->db->prepare("
        SELECT
            (SELECT COALESCE(SUM(berat), 0)
             FROM setoran
             WHERE YEAR(tanggal_setor) = ?) AS total_berat,

            (SELECT COALESCE(SUM(total_harga), 0)
             FROM setoran
             WHERE YEAR(tanggal_setor) = ?) AS total_setoran,

            (SELECT COALESCE(SUM(jumlah), 0)
             FROM pencairan
             WHERE YEAR(tanggal_pencairan) = ?) AS total_pencairan,

            (SELECT COUNT(*)
             FROM setoran
             WHERE YEAR(tanggal_setor) = ?) AS jumlah_setoran,

            (SELECT COUNT(*)
             FROM pencairan
             WHERE YEAR(tanggal_pencairan) = ?) AS jumlah_pencairan
    ");

    $query->execute([
        $tahun,
        $tahun,
        $tahun,
        $tahun,
        $tahun
    ]);

    return $query->fetch(PDO::FETCH_ASSOC);
}


}

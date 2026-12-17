<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $db = new Database();
    $berhasil = $db->hapusPencairan($id);

    if ($berhasil) {
        header("Location: riwayat_pencairan_admin.php?pesan=hapus_berhasil");
        exit;
    }
}

header("Location: riwayat_pencairan_admin.php?pesan=hapus_gagal");
exit;
?>

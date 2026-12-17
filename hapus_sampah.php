<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: kelola_sampah.php");
    exit;
}

$db = new Database();
$id = $_GET['id'];

$berhasil = $db->hapusJenisSampah($id);

if ($berhasil) {
    header("Location: kelola_sampah.php?pesan=berhasil");
} else {
    header("Location: kelola_sampah.php?pesan=gagal");
}
exit;
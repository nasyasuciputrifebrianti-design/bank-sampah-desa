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
    $db->hapusJadwal($id);
}

header("Location: kelola_setoran_jadwal.php");
exit;
?>

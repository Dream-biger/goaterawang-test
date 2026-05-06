<?php
session_start();
include '../koneksi.php';
include '../../security.php';

// Check session
requireLogin();

// Validasi dan sanitasi ID
if (empty($_GET['id_paket']) || !is_numeric($_GET['id_paket'])) {
    die('ID tidak valid!');
}

$id_paket = (int)$_GET['id_paket'];

// Hapus data
$stmt = $koneksi->prepare("DELETE FROM tb_paketwisata WHERE id_paket = ?");
if ($stmt) {
    $stmt->bind_param("i", $id_paket);
    $stmt->execute();
    $stmt->close();
}

// Redirect
header("location: ../paket.php");
?>

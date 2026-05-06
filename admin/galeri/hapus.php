<?php
session_start();
include '../koneksi.php';
include '../security.php';

// Check session
requireLogin();

// Validasi ID
if (empty($_GET['id_galeri']) || !is_numeric($_GET['id_galeri'])) {
    header("Location: ../galeri.php");
    exit;
}

$id_galeri = (int)$_GET['id_galeri'];

// Gunakan prepared statement untuk delete
$stmt = $koneksi->prepare("DELETE FROM tb_galeri WHERE id_galeri = ?");

if ($stmt === false) {
    logError("Prepare failed: " . $koneksi->error);
    header("Location: ../galeri.php");
    exit;
}

$stmt->bind_param("i", $id_galeri);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../galeri.php");
    exit;
} else {
    logError("Delete failed: " . $stmt->error);
    $stmt->close();
    header("Location: ../galeri.php");
    exit;
}
?>

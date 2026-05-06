<?php
session_start();
include '../koneksi.php';
include '../security.php';

// Check session
requireLogin();

// Validasi ID
if (empty($_GET['id_fas']) || !is_numeric($_GET['id_fas'])) {
    header("Location: ../dashboard.php");
    exit;
}

$id_fas = (int)$_GET['id_fas'];

// Gunakan prepared statement untuk delete
$stmt = $koneksi->prepare("DELETE FROM tb_fasilitas WHERE id_fas = ?");

if ($stmt === false) {
    logError("Prepare failed: " . $koneksi->error);
    header("Location: ../dashboard.php");
    exit;
}

$stmt->bind_param("i", $id_fas);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../dashboard.php");
    exit;
} else {
    logError("Delete failed: " . $stmt->error);
    $stmt->close();
    header("Location: ../dashboard.php");
    exit;
}
?>

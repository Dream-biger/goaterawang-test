<?php
session_start();
include '../koneksi.php';
include '../security.php';

// Check session and CSRF
requireLogin();

if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token tidak valid!');
}

// Validasi ID
if (empty($_POST['id_fas']) || !is_numeric($_POST['id_fas'])) {
    die('ID tidak valid!');
}

$id_fas = (int)$_POST['id_fas'];
$nama_fas = sanitizeInput($_POST['nama_fas']);
$deskripsi = sanitizeInput($_POST['deskripsi']);

// Validasi input
if (empty($nama_fas) || empty($deskripsi)) {
    die('Nama fasilitas dan deskripsi harus diisi!');
}

// Update logo jika ada file baru
if (!empty($_FILES['logo_fas']['name'])) {
    $upload_result = validateImageUpload($_FILES['logo_fas'], '../uploads/');
    if (!$upload_result['success']) {
        die('Error upload logo: ' . $upload_result['error']);
    }
    $logo_fas = $upload_result['filename'];
    
    $stmt = $koneksi->prepare("UPDATE tb_fasilitas SET logo_fas = ? WHERE id_fas = ?");
    if ($stmt === false) {
        logError("Prepare failed: " . $koneksi->error);
        die('Database error');
    }
    $stmt->bind_param("si", $logo_fas, $id_fas);
    $stmt->execute();
    $stmt->close();
}

// Update gambar jika ada file baru
if (!empty($_FILES['gambar_fas']['name'])) {
    $upload_result = validateImageUpload($_FILES['gambar_fas'], '../uploads/');
    if (!$upload_result['success']) {
        die('Error upload gambar: ' . $upload_result['error']);
    }
    $gambar_fas = $upload_result['filename'];
    
    $stmt = $koneksi->prepare("UPDATE tb_fasilitas SET gambar_fas = ? WHERE id_fas = ?");
    if ($stmt === false) {
        logError("Prepare failed: " . $koneksi->error);
        die('Database error');
    }
    $stmt->bind_param("si", $gambar_fas, $id_fas);
    $stmt->execute();
    $stmt->close();
}

// Update nama dan deskripsi
$stmt = $koneksi->prepare("UPDATE tb_fasilitas SET nama_fas = ?, deskripsi = ? WHERE id_fas = ?");
if ($stmt === false) {
    logError("Prepare failed: " . $koneksi->error);
    die('Database error');
}

$stmt->bind_param("ssi", $nama_fas, $deskripsi, $id_fas);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../dashboard.php");
    exit;
} else {
    logError("Execute failed: " . $stmt->error);
    $stmt->close();
    die('Gagal mengupdate fasilitas: ' . $koneksi->error);
}
?>

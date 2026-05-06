<?php
session_start();
include '../koneksi.php';
include '../security.php';

// Check session and CSRF token
requireLogin();

if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token tidak valid!');
}

// Sanitasi input
$nama_fas = sanitizeInput($_POST['nama_fas']);
$deskripsi = sanitizeInput($_POST['deskripsi']);

// Validasi input tidak kosong
if (empty($nama_fas) || empty($deskripsi)) {
    die('Nama fasilitas dan deskripsi harus diisi!');
}

$logo_fas = "";
$gambar_fas = "";

// Proses upload logo
if (!empty($_FILES['gambar_file']['name'])) {
    $upload_result = validateImageUpload($_FILES['gambar_file'], '../uploads/');
    if (!$upload_result['success']) {
        die('Error upload logo: ' . $upload_result['error']);
    }
    $logo_fas = $upload_result['filename'];
}

// Proses upload gambar
if (!empty($_FILES['gambar_fas']['name'])) {
    $upload_result = validateImageUpload($_FILES['gambar_fas'], '../uploads/');
    if (!$upload_result['success']) {
        die('Error upload gambar: ' . $upload_result['error']);
    }
    $gambar_fas = $upload_result['filename'];
}

// Gunakan prepared statement untuk insert
$stmt = $koneksi->prepare("INSERT INTO tb_fasilitas (nama_fas, deskripsi, logo_fas, gambar_fas) VALUES (?, ?, ?, ?)");

if ($stmt === false) {
    logError("Prepare failed: " . $koneksi->error);
    die('Database error');
}

$stmt->bind_param("ssss", $nama_fas, $deskripsi, $logo_fas, $gambar_fas);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../dashboard.php");
    exit;
} else {
    logError("Execute failed: " . $stmt->error);
    $stmt->close();
    die('Gagal menambahkan fasilitas: ' . $koneksi->error);
}
?>

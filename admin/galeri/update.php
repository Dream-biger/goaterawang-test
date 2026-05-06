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
if (empty($_POST['id_galeri']) || !is_numeric($_POST['id_galeri'])) {
    die('ID tidak valid!');
}

$id_galeri = (int)$_POST['id_galeri'];
$nama_galeri = sanitizeInput($_POST['nama_galeri']);
$deskripsi = sanitizeInput($_POST['deskripsi']);

// Validasi input
if (empty($nama_galeri) || empty($deskripsi)) {
    die('Nama galeri dan deskripsi harus diisi!');
}

// Memeriksa apakah ada file baru yang diunggah
if (!empty($_FILES['gambar_galeri']['name'])) {
    $upload_result = validateImageUpload($_FILES['gambar_galeri'], '../uploads/');
    if (!$upload_result['success']) {
        die('Error upload gambar: ' . $upload_result['error']);
    }
    $gambar_galeri = $upload_result['filename'];
    
    // Update data termasuk gambar baru
    $stmt = $koneksi->prepare("UPDATE tb_galeri SET 
                              nama_galeri = ?, 
                              deskripsi = ?, 
                              gambar_galeri = ? 
                              WHERE id_galeri = ?");
    
    if ($stmt === false) {
        logError("Prepare failed: " . $koneksi->error);
        die('Database error');
    }
    
    $stmt->bind_param("sssi", $nama_galeri, $deskripsi, $gambar_galeri, $id_galeri);
} else {
    // Update data tanpa mengganti gambar
    $stmt = $koneksi->prepare("UPDATE tb_galeri SET 
                              nama_galeri = ?, 
                              deskripsi = ? 
                              WHERE id_galeri = ?");
    
    if ($stmt === false) {
        logError("Prepare failed: " . $koneksi->error);
        die('Database error');
    }
    
    $stmt->bind_param("ssi", $nama_galeri, $deskripsi, $id_galeri);
}

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../galeri.php");
    exit;
} else {
    logError("Execute failed: " . $stmt->error);
    $stmt->close();
    die('Gagal mengupdate galeri: ' . $koneksi->error);
}
?>

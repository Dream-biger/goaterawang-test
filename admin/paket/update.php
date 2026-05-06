<?php
session_start();
include '../koneksi.php';
include '../../security.php';

// Check session and CSRF
requireLogin();

if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token tidak valid!');
}

// Validasi ID
if (empty($_POST['id_paket']) || !is_numeric($_POST['id_paket'])) {
    die('ID tidak valid!');
}

$id_paket = (int)$_POST['id_paket'];
$nama_paket = sanitizeInput($_POST['nama_paket']);
$deskripsi_paket = sanitizeInput($_POST['deskripsi_paket']);
$fasilitas = sanitizeInput($_POST['fasilitas']);
$harga_paket = (int)$_POST['harga_paket']; // Convert to integer untuk safety

// Validasi input
if (empty($nama_paket) || empty($deskripsi_paket) || $harga_paket <= 0 || empty($fasilitas)) {
    die('Semua field harus diisi dengan benar!');
}

$foto_paket = ""; // Inisialisasi variabel gambar

// Memeriksa apakah ada file baru yang diunggah
if (!empty($_FILES['foto_paket']['name'])) {
    $upload_result = validateImageUpload($_FILES['foto_paket'], '../uploads/');
    if (!$upload_result['success']) {
        die('Error upload gambar: ' . $upload_result['error']);
    }
    $foto_paket = $upload_result['filename'];
    
    // Update data termasuk gambar baru
    $stmt = $koneksi->prepare("UPDATE tb_paketwisata SET 
                              nama_paket = ?, 
                              deskripsi_paket = ?, 
                              fasilitas = ?,
                              harga_paket = ?,
                              foto_paket = ? 
                              WHERE id_paket = ?");
    
    if ($stmt === false) {
        logError("Prepare failed: " . $koneksi->error);
        die('Database error');
    }
    
    $stmt->bind_param("ssssii", $nama_paket, $deskripsi_paket, $fasilitas, $harga_paket, $foto_paket, $id_paket);
} else {
    // Update data tanpa mengganti gambar
    $stmt = $koneksi->prepare("UPDATE tb_paketwisata SET 
                              nama_paket = ?, 
                              deskripsi_paket = ?,
                              fasilitas = ?,
                              harga_paket = ? 
                              WHERE id_paket = ?");
    
    if ($stmt === false) {
        logError("Prepare failed: " . $koneksi->error);
        die('Database error');
    }
    
    $stmt->bind_param("sssii", $nama_paket, $deskripsi_paket, $fasilitas, $harga_paket, $id_paket);
}

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../paket.php");
    exit;
} else {
    logError("Execute failed: " . $stmt->error);
    $stmt->close();
    die('Gagal mengupdate paket wisata: ' . $koneksi->error);
}
?>

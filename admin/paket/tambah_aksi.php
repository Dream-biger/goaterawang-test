<?php
session_start();
include '../koneksi.php';
include '../../security.php';

// Check session and CSRF
requireLogin();

if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token tidak valid!');
}

// Sanitasi input
$nama_paket = sanitizeInput($_POST['nama_paket']);
$deskripsi_paket = sanitizeInput($_POST['deskripsi_paket']);
$harga_paket = (int)$_POST['harga_paket']; // Convert to integer untuk safety
$fasilitas = sanitizeInput($_POST['fasilitas']);

// Validasi input
if (empty($nama_paket) || empty($deskripsi_paket) || $harga_paket <= 0 || empty($fasilitas)) {
    die('Semua field harus diisi dengan benar!');
}

$foto_paket = ""; // Inisialisasi variabel gambar

// Proses upload gambar
if (!empty($_FILES['gambar_file']['name'])) {
    $upload_result = validateImageUpload($_FILES['gambar_file'], '../uploads/');
    if (!$upload_result['success']) {
        die('Error upload gambar: ' . $upload_result['error']);
    }
    $foto_paket = $upload_result['filename'];
}

// Jika gambar tersedia, simpan ke database
if (!empty($foto_paket)) {
    // Gunakan prepared statement untuk insert
    $stmt = $koneksi->prepare("INSERT INTO tb_paketwisata (nama_paket, deskripsi_paket, foto_paket, fasilitas, harga_paket) 
                              VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt === false) {
        logError("Prepare failed: " . $koneksi->error);
        die('Database error');
    }

    $stmt->bind_param("ssssi", $nama_paket, $deskripsi_paket, $foto_paket, $fasilitas, $harga_paket);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: ../paket.php");
        exit;
    } else {
        logError("Execute failed: " . $stmt->error);
        $stmt->close();
        die('Gagal menambahkan paket wisata: ' . $koneksi->error);
    }
} else {
    die('Harap mengunggah file gambar.');
}
?>
<?php
// Koneksi ke database
include '../koneksi.php';

// Tangkap data dari form
$nama_galeri = mysqli_real_escape_string($koneksi, $_POST['nama_galeri'] ?? '');
$deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '');

$gambar_galeri = ""; // Inisialisasi variabel gambar

// Proses upload gambar jika ada file yang diunggah
if (!empty($_FILES['gambar_galeri']['name'])) { 
    $file_name = basename($_FILES['gambar_galeri']['name']);
    $tmp_name = $_FILES['gambar_galeri']['tmp_name'];
    $folder = "../uploads/";

    // Validasi tipe file (hanya gambar)
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($_FILES['gambar_galeri']['type'], $allowed_types)) {
        echo "Format gambar tidak diperbolehkan!";
        exit;
    }

    // Pindahkan file ke folder uploads
    if (move_uploaded_file($tmp_name, $folder . $file_name)) {
        $gambar_galeri = $file_name; // Simpan nama file saja
    } else {
        echo "Gagal mengunggah file!";
        exit;
    }
}

// Simpan data ke database jika ada gambar
if (!empty($gambar_galeri)) {
    $query = "INSERT INTO tb_galeri (nama_galeri, deskripsi, gambar_galeri) 
              VALUES ('$nama_galeri', '$deskripsi', '$gambar_galeri')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../galeri.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "Gambar tidak tersedia!";
}
?>

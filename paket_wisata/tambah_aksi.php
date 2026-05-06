<?php
// Koneksi ke database
include '../koneksi.php';

// Menangkap data dari form
$nama_paket = $_POST['nama_paket'];
$deskripsi_paket = $_POST['deskripsi_paket'];
$harga_paket = $_POST['harga_paket'];
$fasilitas = $_POST['fasilitas']; // Menangkap data fasilitas dari form

$foto_paket = ""; //Inisialisasi variabel gambar

// Cek apakah file gambar diunggah
if (!empty($_FILES['gambar_file']['name'])) {
    // Proses upload file
    $file_name = $_FILES['gambar_file']['name'];
    $tmp_name = $_FILES['gambar_file']['tmp_name'];
    $folder = "../uploads/";

    // Pindahkan file ke folder uploads
    if (move_uploaded_file($tmp_name, $folder . $file_name)) {
        $foto_paket = $folder . $file_name; // Path ke file yang diunggah
    } else {
        echo "Gagal mengunggah file!";
        exit;
    }
}

// Jika gambar tersedia, simpan ke database
if (!empty($foto_paket)) {
    // Gunakan prepared statements atau mysqli_real_escape_string() untuk mencegah SQL injection
    $nama_paket = mysqli_real_escape_string($koneksi, $nama_paket);
    $deskripsi_paket = mysqli_real_escape_string($koneksi, $deskripsi_paket);
    $fasilitas = mysqli_real_escape_string($koneksi, $fasilitas);
    $harga_paket = mysqli_real_escape_string($koneksi, $harga_paket);

    $query = "INSERT INTO tb_paketwisata (nama_paket, deskripsi_paket, foto_paket, fasilitas, harga_paket) 
              VALUES ('$nama_paket', '$deskripsi_paket', '$foto_paket', '$fasilitas', '$harga_paket')";
    mysqli_query($koneksi, $query);

    // Redirect ke dashboard
    header("location:paket.php");
} else {
    echo "Harap mengunggah file gambar.";
}
?>
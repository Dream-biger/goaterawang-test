<?php
// Koneksi ke database
include '../koneksi.php';

// Menangkap data yang dikirim dari form
$id_paket = $_POST['id_paket'];
$nama_paket = $_POST['nama_paket'];
$deskripsi_paket = $_POST['deskripsi_paket'];
$fasilitas = $_POST['fasilitas'];
$harga_paket = $_POST['harga_paket'];

// Memeriksa apakah ada file baru yang diunggah
if ($_FILES['foto_paket']['name'] != "") {
    $foto_paket = $_FILES['foto_paket']['name'];
    $tmp_file = $_FILES['foto_paket']['tmp_name'];
    $target_dir = "../uploads/";

    // Pindahkan file ke folder tujuan
    move_uploaded_file($tmp_file, $target_dir . $foto_paket);

    // Update data termasuk gambar baru
    $query = "UPDATE tb_paketwisata SET 
              nama_paket = '$nama_paket', 
              deskripsi_paket = '$deskripsi_paket', 
              fasilitas = '$fasilitas',
              harga_paket = '$harga_paket',
              foto_paket = '$foto_paket' 
              WHERE id_paket = '$id_paket'";
} else {
    // Update data tanpa mengganti gambar
    $query = "UPDATE tb_paketwisata SET 
              nama_paket = '$nama_paket', 
              deskripsi_paket = '$deskripsi_paket',
              fasilitas = '$fasilitas',
              harga_paket = '$harga_paket' 
              WHERE id_paket = '$id_paket'";
}


// Eksekusi query
mysqli_query($koneksi, $query);

// Redirect ke dashboard
header("Location:paket.php");
?>

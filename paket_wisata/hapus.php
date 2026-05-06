<?php
//koneksi
include '../koneksi.php';

// menangkap data id yang dikirim dari url
$id_paket= $_GET['id_paket'];

//menghapus data 
mysqli_query($koneksi, "delete from tb_paketwisata where id_paket='$id_paket' ");

//mengalihkan halaman ke dashboard.php
header("location: ../admin/index.php");
?>

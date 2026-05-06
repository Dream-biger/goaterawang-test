<?php
//koneksi
include '../koneksi.php';

// menangkap data id yang dikirim dari url
$id_saran= $_GET['id_saran'];

//menghapus data 
mysqli_query($koneksi, "delete from tb_saran where id_saran='$id_saran' ");

//mengalihkan halaman ke dashboard.php
header("location: ../admin/saran.php");
?>

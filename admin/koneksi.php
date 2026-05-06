<?php
$koneksi = mysqli_connect("localhost","root","","db_goatrawang");

// check commection
if (mysqli_connect_errno()){
    echo"koneksi database gagal : ". mysqli_connect_errno_error();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../img/LOGO/LOGO HIJAU BG KOSONG.png" type="image/x-icon">
    <title> Goa terawang Eco Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,700;1,400&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+SC:wght@600&display=swap" rel="stylesheet">

    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="../img/LOGO/LOGO GT ECOPARK.png" alt="Logo" width="50" height="50" class="me-2">
            Goa Terawang Eco Park
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto text-center">
                <li class="nav-item"><a class="nav-link" href="../admin/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/index.php/#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="fas.php">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link" href="../paket_wisata/paket.php">Paket Wisata</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                <li class="nav-item"><a class="nav-link" href="#visitorArchive">Kotak Saran Pengunjung</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/login.php">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

                <br/>
                <?php 
                include '../koneksi.php';
                $id_paket= $_GET['id_paket'];
                $data = mysqli_query($koneksi, "select * from tb_paketwisata where id_paket='$id_paket'");
                while($d = mysqli_fetch_array($data)){

                        ?>
                        
                        <form method="post" action="update.php" enctype="multipart/form-data">

                            <table>
                                <tr>
                                    <td>Nama Paket</td>
                                    <td> 
                                        <input class="box" type="hidden" name="id_paket" value="<?php echo $d['id_paket']; ?>">
                                        <input class="box" type="text" name="nama_paket" value="<?php echo $d['nama_paket']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Deskripsi</td>
                                    <td><input class="box" type="text" name="deskripsi_paket" value="<?php echo $d['deskripsi_paket']; ?>"></td>
                                </tr>
                                <tr>
                                    <td>Harga</td>
                                    <td><input class="box" type="text" name="harga-paket" value="<?php echo $d['harga_paket']; ?>"></td>
                                </tr>
                                <tr>
                                    <td>Fasilitas</td>
                                    <td><input class="box" type="text" name="fasilitas" value="<?php echo $d['fasilitas']; ?>"></td>
                                </tr>
                                <tr>
                                <td>Gambar</td>
                                    <td>
                                        <input class="box" type="file" name="foto_paket">
                                        <br>
                                        <img src="../uploads/<?php echo $d['foto_paket']; ?>" width="100px" alt="Gambar Saat Ini">
                                    </td>
                                </tr>

                                <tr>
                                    <td><a href="tampil.php" class="tombol">KEMBALI</a></td>
                                    <td><input type="submit" class="tombol" value="SIMPAN"></td>
                                </tr>
                            </table>
                    </form>
                    <?php
        }
        ?>
   
                <footer>© 2024 Rosvika Dwi Umanisti.</footer>
</body>
</html>
        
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
<!--Logo Brand-->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="img/LOGO/LOGO HIJAU BG KOSONG.png" alt="Logo" width="50" height="50" class="me-2">
            <span class="brand-text">Goa Terawang EcoPark</span>
        </a>
        <!-- Burger Menu -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
         <!-- Menu Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../admin/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="../fasilitas/fas.php">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link" href="paket.php">Paket Wisata</a></li>
                <li class="nav-item"><a class="nav-link" href="../kontak.php">Kontak</a></li>
                <li class="nav-item"><a class="nav-link" href="#visitorArchive">Kotak Saran Pengunjung</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!--Paket-->
<br/>
<br/>
<br/>


    <a class="tombol" href="tambah.php">TAMBAH PAKET WISATA</a>
        <br/>
        <br/>
            <table  >

                <tr >
                    <th>No</th>
                    <th>ID</th>
                    <th>Nama Paket</th>
                    <th>Deskripsi</th> 
                    <th>Fasilitas</th>
                    <th>Harga</th>
                    <th>Gambar</th>
                    <th>AKSI</th>

                    
                </tr>
                <?php 
                include '../koneksi.php';
                $no=1;
                $data = mysqli_query($koneksi,"select *from tb_paketwisata");
                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo $no++;?> </td>
                    <td><?php echo $d['id_paket'];?> </td>
                    <td><?php echo $d['nama_paket'];?> </td>
                    <td><?php echo $d['deskripsi_paket'];?> </td>
                    <td><?php echo $d['fasilitas'];?> </td>
                    <td><?php echo $d['harga_paket'];?> </td>
                    <td>
                        <?php if (!empty($d['foto_paket'])) { ?>
                            <a href="../uploads/<?php echo $d['foto_paket']; ?>" target="_blank">
                                <img src="../uploads/<?php echo $d['foto_paket']; ?>" width="50px" alt="Foto Paket">
                            </a>
                        <?php } else { ?>
                            <span>No Image</span>
                        <?php } ?>
                    </td>



                    <td>
                        <a class="tombol" href="edit.php?id_paket=<?php echo $d['id_paket']?>">Edit</a>
                        <a class="tombol" href="hapus.php?id_paket=<?php echo $d['id_paket']?>">Hapus</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </table>
    

       
    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">Kontak</h2>
            <p>Hubungi kami untuk informasi lebih lanjut:</p>
            <p><i class="fas fa-envelope"></i> <strong>Email:</strong> goaterawangepark@gmail.com </p>
            <p><i class="fas fa-phone"></i> <strong>Telepon:</strong> +62 813-3950-5511</p>
            <p><i class="fab fa-instagram"></i> <strong>Instagram:</strong> <a href="https://www.instagram.com/goaterawang.ecopark" target="_blank">@goaterawang.ecopark</a></p>
            <p><i class="fab fa-facebook"></i> <strong>Facebook:</strong> <a href="https://www.instagram.com/goaterawang.ecopark" target="_blank">@goaterawang.ecopark</a></p>
            <p><i class="fab fa-tiktok"></i> <strong>Tiktok:</strong> <a href="https://www.instagram.com/goaterawang.ecopark" target="_blank">@goaterawang.ecopark</a></p>
            <p><i class="fab fa-whatsapp"></i> <strong>Whats App Admin:</strong> <a href="https://www.instagram.com/goaterawang.ecopark" target="_blank">@goaterawang.ecopark</a></p>
        </div>
    </section>


    <!-- Footer -->
    <footer class="py-3 bg-dark text-white text-center">
        <p>&copy; 2025 Goa Terawang Eco Park by Rosvika Dwi. Semua Hak Dilindungi.</p>
    </footer>

<!--JS-->
    <!--Navbar JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener("scroll", function() {
    let navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
    });
</script>
    
  
    
</body>
</html>

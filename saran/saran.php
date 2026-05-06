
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
                <li class="nav-item"><a class="nav-link" href="../fasilitas/fas.php">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link" href="../paket_wisata/paket.php">Paket Wisata</a></li>
                <li class="nav-item"><a class="nav-link" href="../kontak.php">Kontak</a></li>
                <li class="nav-item"><a class="nav-link" href="#visitorArchive">Kotak Saran Pengunjung</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>


<!--Saran-->
<br/>
<br/>
<br>
<h2 class="heading-container"> SARAN DAN MASUKAN PENGUNJUNG</h2>

    <a class="tombol" href="tambah.php">Tambah Menu</a>
        <br/>
        <br/>
            <table >

                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Nama Pengunjung</th>
                    <th>Pesan</th> 
                    <th>Email</th>
                    <th>Tanggal</th>
                    <th></th>

                    
                </tr>
                <?php 
                include '../koneksi.php';
                $no=1;
                $data = mysqli_query($koneksi,"select *from tb_saran");
                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo $no++;?> </td>
                    <td><?php echo $d['id_saran'];?> </td>
                    <td><?php echo $d['nama'];?> </td>
                    <td><?php echo $d['pesan'];?> </td>
                    <td><?php echo $d['email'];?> </td>
                    <td><?php echo $d['tanggal'];?> </td>
                    <td>
                        <a class="tombol" href="edit.php?id_saran=<?php echo $d['id_saran']?>">Edit</a>
                        <a class="tombol" href="hapus.php?id_saran=<?php echo $d['id_saran']?>">Hapus</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </table>
    
            </div>        
       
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
    <footer class="py-3 bg-dark text-white text-left">
    <h2 class="mb-4">Kontak</h2>
            <p>Hubungi kami untuk informasi lebih lanjut:</p>
            <p><i class="fas fa-envelope"></i> <strong>Email:</strong> goaterawangepark@gmail.com </p>
            <p><i class="fas fa-phone"></i> <strong>Telepon:</strong> +62 813-3950-5511</p>
            <p><i class="fab fa-instagram"></i> <strong>Instagram:</strong> <a href="https://www.instagram.com/goaterawang.ecopark" target="_blank">@goaterawang.ecopark</a></p>
            <p><i class="fab fa-facebook"></i> <strong>Facebook:</strong> <a href="https://www.instagram.com/goaterawang.ecopark" target="_blank">@goaterawang.ecopark</a></p>
            <p><i class="fab fa-tiktok"></i> <strong>Tiktok:</strong> <a href="https://www.instagram.com/goaterawang.ecopark" target="_blank">@goaterawang.ecopark</a></p>
            <p><i class="fab fa-whatsapp"></i> <strong>Whats App Admin:</strong> <a href="https://www.instagram.com/goaterawang.ecopark" target="_blank">@goaterawang.ecopark</a></p>
        <p>&copy; 2025 Goa Terawang Eco Park by Rosvika Dwi. Semua Hak Dilindungi.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const navbar = document.querySelector(".navbar");
            window.addEventListener("scroll", function () {
                if (window.scrollY > 50) {
                    navbar.classList.add("scrolled");
                } else {
                    navbar.classList.remove("scrolled");
                }
            });
        });
    </script>
    
  
    
</body>
</html>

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
                <li class="nav-item"><a class="nav-link" href="paket.php">Paket Wisata</a></li>
                <li class="nav-item"><a class="nav-link" href="../galeri/tampil.php">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="#visitorArchive">Kotak Saran Pengunjung</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/login.php">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>


<!--Paket-->
    <section id="facilities" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">PAKET WISATA</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <form method="post" action="tambah_aksi.php" enctype="multipart/form-data">
                        <table>
                            <tr>
                                <td>Nama Paket Wisata</td>
                                <td><input type="text" name="nama_paket" required></td>
                            </tr>
                            <tr>
                                <td>DESKRIPSI</td>
                                <td><textarea name="deskripsi_paket" rows="4" cols="50" required></textarea></td>
                            </tr>
                            <tr>
                                <td>Fasilitas</td>
                                <td><textarea name="fasilitas" rows="4" cols="50" required placeholder="Fasilitas dipisahkan dengan koma"></textarea></td>
                            </tr>
                            <tr>
                                <td>Harga</td>
                                <td><input type="text" name="harga_paket" required></td>
                            </tr>
                            <tr>
                                <td>Upload Gambar</td>
                                <td><input type="file" name="gambar_file"></td>
                            </tr>
                            

                            <tr>
                                <td><a href="fas.php">Kembali</a></td>
                                <td><input type="submit" value="Simpan"></td>
                            </tr>
                        </table>
                    </form>


                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section id="location" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4">Lokasi</h2>
            <p>Kami berlokasi di desa kedungwungu kecamatan todanan kabupaten blora, mudah dijangkau dari berbagai arah.</p>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.404047118283!2d111.19255377475743!3d-6.961571793038912!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77498e0a22d56d%3A0x5620d3b0dd949b8b!2sGoa%20Terawang%20Todanan!5e0!3m2!1sid!2sid!4v1736306277057!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>

    <!-- Visitor Archive Section -->
    <section id="visitorArchive" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4"> Saran dan Masukkan Pengunjung </h2>
            <p class="text-center"> Catat data pengunjung yang telah datang ke tempat wisata kami. </p>
            <form>
                <div class="mb-3">
                    <label for="visitornama_galeri" class="form-label">Nama Pengunjung</label>
                    <input type="text" class="form-control" id="visitornama_galeri" placeholder="Masukkan nama lengkap">
                </div>
                <div class="mb-3">
                    <label for="visitorEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="visitorEmail" placeholder="Masukkan email">
                </div>
                <div class="mb-3">
                    <label for="visitDate" class="form-label">Tanggal Kunjungan</label>
                    <input type="date" class="form-control" id="visitDate">
                </div>
                <div class="mb-3">
                    <label for="visitorEmail" class="form-label">Pesan</label>
                    <input type="text" class="form-control" id="visitorPesan" placeholder="Masukkan pesan">
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </form>
        </div>
    </section>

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

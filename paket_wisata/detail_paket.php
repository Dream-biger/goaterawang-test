<?php
include "../koneksi.php";

if (isset($_GET['id'])) {
    $id_paket = $_GET['id'];
    $query = "SELECT * FROM tb_paketwisata WHERE id_paket = '$id_paket'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $data_paket = mysqli_fetch_assoc($result);
        ?>

        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo $data_paket['nama_paket']; ?></title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="../css/style.css" rel="stylesheet">
        </head>
        <body>
    <!--NAVBAR-->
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
<!--Detail Paket--->
        <?php include '../koneksi.php'; ?>

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="package-details">
                        <img src="../uploads/<?php echo $data_paket['foto_paket']; ?>" alt="<?php echo $data_paket['nama_paket']; ?>" class="package-image">
                        <h2 class="package-title"><?php echo $data_paket['nama_paket']; ?></h2>
                        <div class="package-content">  <div class="package-description">
                                <p><?php echo $data_paket['deskripsi_paket']; ?></p>
                            </div>
                            <div class="package-facilities"> Fasilitas:
                            <?php
                            $fasilitas_string = $data_paket['fasilitas'];
                            $fasilitas_array = explode(",", $fasilitas_string);

                            echo "<ul>";
                            foreach ($fasilitas_array as $fasilitas) {
                                echo "<li>". trim($fasilitas). "</li>";
                            }
                            echo "</ul>";
                            ?>
                            </div>
                        </div>
                        <div class="package-price">
                            Harga Paket Mulai Dari: <?php echo $data_paket['harga_paket']; ?>,- Per Pax
                        </div>
                        <div class="package-notes">
                            Di Sarankan Booking Selain Di Hari Weekend
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include '../koneksi.php'; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        </body>
        </html>

        <?php
    } else {
        echo "Data paket wisata tidak ditemukan.";
    }
} else {
    echo "ID paket wisata tidak valid.";
}
?>
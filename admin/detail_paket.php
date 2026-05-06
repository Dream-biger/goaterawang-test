<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id_paket = $_GET['id'];
    $query = "SELECT * FROM tb_paketwisata WHERE id_paket = '$id_paket'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $data_paket = mysqli_fetch_assoc($result);
        ?>
<!DOCTYPE html>
<html>
<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="../img/LOGO/LOGO HIJAU BG KOSONG.png" type="">

  <title> Goa Terawang EcoPark</title>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- Owl Carousel CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
   <!-- Link Font Awesome versi terbaru -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- font awesome style -->
  <link href="../css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="../css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="../css/responsive.css" rel="stylesheet" />

</head>
<style>
  /* Package Details */
  .breadcrumb {
    
    font-size: 16px;
    font-weight: bold;
    background-color: #ffffff;
    justify-content: center;
    text-transform: uppercase;
    text-align: center; /* Pusatkan teks */
    padding: 10px 0;
    margin-top: 55px;
    
}


.breadcrumb .breadcrumb-item a{
  color: #e74c3c;
}
.breadcrumb a:hover {
    color:rgb(55, 255, 0); /* Warna saat hover */
}
.package-details {
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    padding: 15px;
    text-align: center;
}

.package-image {
    width: 100%;
    max-height: 400px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
}

.package-title {
    font-size: 28px;
    font-weight: bold;
    color:rgb(13, 41, 25);
    margin-bottom: 15px;
}

.package-description p {
    font-size: 16px;
    color: #555;
    line-height: 1.6;
}

.package-facilities ul {
    list-style: circle;
    list-style-position: inside;
    padding: 0;
}

.package-facilities li {
    
    text-align: left;
    margin: 5px 0;
    padding: 8px;
    border-radius: 5px;
    color: #2c3e50;
    font-weight: 500;
}

.package-price {
    font-size: 22px;
    font-weight: bold;
    color: #e74c3c;
    margin-top: 15px;
}

.package-notes {
    font-style: italic;
    color: #777;
    margin-top: 10px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .package-details {
        padding: 15px;
    }
    .package-title {
        font-size: 24px;
    }
    .package-description p {
        font-size: 14px;
    }
    .package-price {
        font-size: 20px;
    }
}

</style>
<body>

  
    <!-- header section strats -->
    <header class="header_section">
      <div class="header_top">
        <div class="container-fluid ">
          <div class="contact_nav">
            <a href="">
              <i class="fa fa-phone" aria-hidden="true"></i>
              <span>
                Call : +62 82339505511
              </span>
            </a>
            <a href="mailto:goaterawangecopark@gmail.com">
              <i class="fa fa-envelope" aria-hidden="true"></i>
              <span>
                Email : goaterawangecopark@gmail.com
              </span>
            </a>
            <a href="https://www.instagram.com/goaterawang.ecopark?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==">
              <i class="fa-brands fa-instagram" aria-hidden="true"></i>
              <span>
                Instagram
              </span>
            </a>
          </div>
        </div>
      </div>
      <div class="header_bottom">
        <div class="container-fluid">
          <nav class="navbar navbar-expand-lg custom_nav-container ">
            <a class="navbar-brand" href="index.php">
              <img src="img/LOGO/LOGO HIJAU BG KOSONG.png" alt="Logo" width="50" height="50" class="me-2">
              <span>
                Goa Terawang EcoPark
              </span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class=""> </span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav  ">
                <li class="nav-item active">
                  <a class="nav-link" href="../index.php">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="../fasilitas.php">Fasilitas</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="../galeri.php">Galeri</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="../paket.php">Paket Wisata</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="../about.html"> About</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="../review.php">Review</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="login.php"> <i class="fa fa-user" aria-hidden="true"></i> Admin</a>
                </li>
              </ul>
            </div>
          </nav>
        </div>
      </div>
    </header>


                


    <!-- Paket Wisata Section -->
<section id="paket-wisata" class="py-5">

  <div class="container">
  <div class="breadcrumb">
      <ol class="breadcrumb justify-content-center text-uppercase">
          <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="../paket.php">Paket Wisata</a></li>
          <li class="breadcrumb-item active" aria-current="page">Detail Paket</li>
      </ol>
  </div>
    <div class="row">
       <?php include 'koneksi.php'; ?>

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="package-details">
                        <img src="uploads/<?php echo $data_paket['foto_paket']; ?>" alt="<?php echo $data_paket['nama_paket']; ?>" class="package-image">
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

        <?php include 'koneksi.php'; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    </div>
  </div>
</section>

<!-- info section -->

<section class="info_section layout_padding2">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-lg-3 info_col">
          <div class="info_contact">
            <h4>
              Address
            </h4>
            <div class="contact_link_box">
              <a href="https://maps.app.goo.gl/f6FCAvZAo7y5eGgh8">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>
                  Location
                </span>
              </a>
              <a href="https://l.instagram.com/?u=https%3A%2F%2Fwa.me%2Fmessage%2FXCKILPKYEE7CL1%3Ffbclid%3DPAZXh0bgNhZW0CMTEAAaZC9ta9cto6vcJnAAm72tdOFt6ucA_hQXq4l9xqhLtTIWZ46tYsuTX-Jkw_aem_iC2SzdtHAEeZIjIjS3jkCw&e=AT1MXzVb-9ervCDJG5xSe0a61A3LTPfS9KR9hD4Oo2U2otmvUJEhaBaguL_5glT6MdsrIMajDaFEriVq_jHfcYIV0N7du0IdHLC97FI">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>
                  Call +62 82339505511
                </span>
              </a>
              <a href="mailto:goaterawangecopark@gmail.com">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span>
                  goaterawangecopark@gmail.com
                </span>
              </a>
            </div>
          </div>
          <div class="info_social">
            <a href="https://www.facebook.com/profile.php?id=61571196638301">
              <i class="fa-brands fa-facebook" aria-hidden="true"></i>
            </a>
            <a href="https://l.instagram.com/?u=https%3A%2F%2Fwa.me%2Fmessage%2FXCKILPKYEE7CL1%3Ffbclid%3DPAZXh0bgNhZW0CMTEAAaZC9ta9cto6vcJnAAm72tdOFt6ucA_hQXq4l9xqhLtTIWZ46tYsuTX-Jkw_aem_iC2SzdtHAEeZIjIjS3jkCw&e=AT1MXzVb-9ervCDJG5xSe0a61A3LTPfS9KR9hD4Oo2U2otmvUJEhaBaguL_5glT6MdsrIMajDaFEriVq_jHfcYIV0N7du0IdHLC97FI">
              <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            </a>
            <a href="https://www.tiktok.com/@goaterawangecopark?is_from_webapp=1&sender_device=pc">
              <i class="fa-brands fa-tiktok" aria-hidden="true"></i>
            </a>
            <a href="https://www.instagram.com/goaterawang.ecopark?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==">
              <i class="fa-brands fa-instagram" aria-hidden="true"></i>
            </a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 info_col">
          <div class="info_detail">
            <h4>
              Tiket
            </h4>
            <p>
              Tiket Masuk: Rp 10.000
            </p>
            <h4>Parkir</h4>
            <ul>
            <li>Motor: 2000</li>
            <li>Mobil: 5000</li>
            <li>Bus Sedang: 15000</li>
            <li>Bus Besar: 25.000</li>
          </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-2 mx-auto info_col">
          <div class="info_link_box">
            <h4>
              Links
            </h4>
            <div class="info_links">
              <a class="active" href="../index.php">
                <img src="images/nav-bullet.png" alt="">
                Home
              </a>
              <a class="" href="../about.html">
                <img src="images/nav-bullet.png" alt="">
                About
              </a>
              <a class="" href="../fasilitas.php">
                <img src="images/nav-bullet.png" alt="">
                Fasilitas
              </a>
              <a class="" href="../review.php">
                <img src="images/nav-bullet.png" alt="">
                Contact 
              </a>
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </section>

  <!-- end info section -->

  <!-- footer section -->
  <section class="footer_section">
    <div class="container">
      <p>
        &copy; <span id="displayYear"></span> All Rights Reserved By
        <a href="index.php">Goa Terawang EcoPark</a>
      </p>
    </div>
  </section>
  <!-- footer section -->

  <!-- jQery -->
  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script type="text/javascript" src="js/bootstrap.js"></script>
  <!-- owl slider -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- custom js -->
  <script type="text/javascript" src="js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->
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
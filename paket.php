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
  <link rel="shortcut icon" href="img/LOGO/LOGO HIJAU BG KOSONG.png" type="">

  <title> Goa Terawang EcoPark </title>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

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
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

</head>
<style>
  /* Style untuk section Paket Wisata */
#paket-wisata {
    background-color: #f8f9fa;
    padding: 50px 0;
}

/* Container styling */
.container1 {
    max-width: 1100px;
    margin: auto;
}

/* Heading styling */
#paket-wisata h2 {
    font-size: 2rem;
    font-weight: bold;
    color: #28a745;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    margin-bottom: 30px;
}

/* Card Styling */
.card1 {
    transition: transform 0.3s ease-in-out;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.card1:hover {
    transform: scale(1.03);
}

.card1-img-top {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

.card1-body {
    padding: 15px;
    background-color: #fff;
}

.card1-body h5 {
    font-size: 1.2rem;
    font-weight: bold;
    color: #343a40;
    margin-bottom: 10px;
}

.card1-text {
    font-size: 0.9rem;
    color: #6c757d;
    min-height: 50px;
}

.btn1 {
    background-color: #28a745;
    border: none;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 0.9rem;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.btn1:hover {
    background-color: #218838;
}

/* Responsive Design */
@media (max-width: 768px) {
    .col-md-4 {
        width: 50%;
    }
    .card1 {
        margin-bottom: 20px;
    }
    #paket-wisata h2 {
        font-size: 1.8rem;
    }
}

@media (max-width: 576px) {
    .col-md-4 {
        width: 100%;
    }
    .card1-img-top {
        height: 160px;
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
                <li class="nav-item">
                  <a class="nav-link" href="index.php">Home </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="fasilitas.php">Fasilitas</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="galeri.php">Galeri</a>
                </li>
                <li class="nav-item active">
                  <a class="nav-link " href="paket.php">Paket Wisata<span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="about.html"> About</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="review.php">Review</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="admin/login.php"> <i class="fa fa-user" aria-hidden="true"></i> Admin</a>
                </li>
                
              </ul>
            </div>
          </nav>
        </div>
      </div>
    </header>
<br/>
<br/>
<br/>
<br/>
    <!-- Paket Wisata Section -->
<section id="paket-wisata" class="py-5">
  <div class="container1">
    <h2 class="text-center mb-4">Paket Wisata</h2>
    <div class="row">
        <?php 
                include "koneksi.php";
                // Ambil data paket dari database
                $query = "SELECT * FROM tb_paketwisata";
                $result = mysqli_query($koneksi, $query);
                // Loop data paket dari database
                while ($row = mysqli_fetch_assoc($result)) { 
                ?>
      <!-- Paket 1 -->
      <div class="col-md-4 mb-4">
        <div class="card1 shadow-lg border-0">
        <img src="admin/uploads/<?php echo !empty($row['foto_paket']) ? $row['foto_paket'] : ''; ?>" alt="<?php echo htmlspecialchars($row['nama_paket']); ?>" class="card1-img-top">
          <div class="card1-body text-center">
            <h5 ><?php echo htmlspecialchars($row['nama_paket']); ?></h5>
            <p class="card1-text"><?php echo htmlspecialchars($row['deskripsi_paket']); ?> </p>
            <a href="admin/detail_paket.php?id=<?php echo $row['id_paket']; ?>" class="btn1 btn-success">Detail</a>
          </div>
        </div>
      </div>
      <?php 
        } 
        ?>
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
              Tiket masuk: Rp 10.000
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
              <a class="active" href="index.php">
                <img src="images/nav-bullet.png" alt="">
                Home
              </a>
              <a class="" href="about.html">
                <img src="images/nav-bullet.png" alt="">
                About
              </a>
              <a class="" href="fasilitas.php">
                <img src="images/nav-bullet.png" alt="">
                Fasilitas
              </a>
              <a class="" href="review.php">
                <img src="images/nav-bullet.png" alt="">
                Review 
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 info_col">
          <div class="info_detail">
            <h4>
              Contak Us
            </h4>
            <p>
              Silahkan menghubungi kami melalui kontak yang tertera
            </p>
            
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
   <!-- Chat Bot JS -->  <script src="CHAT_BOT/assets/goa-chatbot-embed.js"></script>
</body>

</html>
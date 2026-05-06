<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="Goa Terawang EcoPark, Wisata Alam, Blora, Tempat Wisata Jawa Tengah">
  <meta name="description" content="Goa Terawang EcoPark adalah destinasi wisata alam di Blora yang menawarkan keindahan goa dan alam hijau yang asri.">

  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="img/LOGO/LOGO HIJAU BG KOSONG.png" type="">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="/goaterawang/css/chatbot-widget.css">
  <title> Goa Terawang EcoPark </title>

  <?php 
  session_start();
  include 'security.php';
  include 'koneksi.php';
  ?>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />
<!-- Link Font Awesome versi terbaru -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
  <!-- Gemini Chatbot Widget -->
  <link rel="stylesheet" href="css/gemini_widget.css">
  <script src="js/gemini_widget.js"></script>

</head>
<style>
  /* Rating + Meta */
.rating-row {
  display: flex;
  align-items: center;
  margin-top: 10px;
  font-size: 14px;
  color: #ffce00;
  justify-content: space-between;
}
.contain{
    background:rgb(34, 69, 16);
}
.box2 {
    word-wrap: break-word;
    overflow: hidden;
    background-color: #fff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    max-width: 600px;
    margin: auto;
}

.stars {
  font-size: 16px;
  letter-spacing: 1px;
}


.review-meta {
  font-size: 12px;
  color: #bbb;
}

.label-baru {
  background-color: #fff;
  color: #000;
  font-size: 10px;
  padding: 2px 6px;
  border-radius: 3px;
  margin-left: 8px;
  font-weight: bold;
}

/* Galeri foto dalam satu baris, geser jika banyak */
.gbr-review {
  display: flex;
  gap: 6px;
  margin-top: 10px;
  overflow-x: auto;
}

.gbr-review img {
  width: 90px;
  height: 90px;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  flex-shrink: 0;
}
.img-box {
  width: 35px;
  height: 35px;
  align-items: center;
  border-radius: 50%;
  overflow: hidden;
}

.img-box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.owl-nav {
  text-align: center;
  margin-top: 15px;
}

.owl-nav .prev-btn,
.owl-nav .next-btn {
  background-color: #2a631a;
  color: white;
  font-size: 20px;
  padding: 10px 15px;
  border-radius: 50%;
  margin: 0 10px;
  
  transition: 0.3s;
}

.owl-nav .prev-btn:hover,
.owl-nav .next-btn:hover {
  background-color: #022d0d;
}

.detail-teks3 {
  max-height: 150px;
  overflow-y: auto;
  font-size: 14px;
  color: #333;
  line-height: 1.6;
  word-wrap: break-word;
  word-break: break-word;  /* PENTING untuk teks tanpa spasi */
  padding-right: 5px;
}

/* Scrollbar agar tetap rapi */
.detail-teks3::-webkit-scrollbar {
  width: 6px;
}
.detail-teks3::-webkit-scrollbar-thumb {
  background-color: #ccc;
  border-radius: 4px;
}
@media (max-width: 600px) {
  .detail-teks3 {
    max-height: 150px;
    font-size: 13px;
  }
}



</style>
<body class="sub_page">

  <div class="hero_area">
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
                <li class="nav-item">
                  <a class="nav-link" href="paket.php">Paket Wisata</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="about.html"> About</a>
                </li>
                <li class="nav-item active">
                  <a class="nav-link" href="review.php">Review<span class="sr-only">(current)</span></a>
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
    <!-- end header section -->
  </div>

  <!---->
  
  <!-- contact section -->
  <section class="contact_section layout_padding-top">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-4 col-md-5 offset-md-1">
          <div class="heading_container">
            <h2>
              Berikan Ulasan Anda
            </h2>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-4 col-md-5 offset-md-1">
          <div class="form_container">
            <form method="post" enctype="multipart/form-data" action="saran/tambah_aksi.php">
              <?php csrfTokenInput(); ?>
              <div>
                <input name="nama" type="text" placeholder="Your Name" required maxlength="100" />
              </div>
              <div>
                <input name="email" type="email" placeholder="Email" required maxlength="100" />
              </div>
              <div>
                <input type="text" class="message-box" placeholder="Pesan" name="pesan" maxlength="500" oninput="countChars(this)" required/>
                    <p><span id="charCount">0</span>/500 karakter</p>

                    <script>
                    function countChars(el) {
                        let maxLength = 500;
                        let currentLength = el.value.length;
                        document.getElementById("charCount").textContent = currentLength + "/" + maxLength;
                    }
                    </script>
              </div>
              <div>
                <label>Upload Foto (JPG, PNG, GIF - Max 5MB per file)</label>
                <input name="gambar[]" type="file" accept="image/jpeg,image/png,image/gif" multiple />
              </div>
              <div class="btn_box">
                <button type="submit">
                  Kirim
                </button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-lg-7 col-md-6 px-0">
          <div class="map_container">
            <div class="map">
              <iframe 
               src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3496.294197846609!2d111.19255377438351!3d-6.961571793038914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77498e0a22d56d%3A0x5620d3b0dd949b8b!2sGoa%20Terawang%20Eco%20Park!5e1!3m2!1sid!2sid!4v1741494201211!5m2!1sid!2sid" 
              width="100%" 
              height="400" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy">
            </iframe>
            
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end contact section -->
<section class="container ">
    <div class="heading_container1">
      <h2>Review <span>Pengunjung</span></h2>
    </div>
  <div class="owl-carousel owl-theme">
  <?php 
  include 'koneksi.php';
  $data = mysqli_query($koneksi, "SELECT * FROM tb_saran");
  while ($d = mysqli_fetch_array($data)) {
  ?>
  <div class="item">
    <div class="box2">
      <div class="client_id">
       
        <div class="name">
          <h6><?php echo $d['nama']; ?></h6>
          <p><?php echo $d['email']; ?></p>
        </div>
      </div>

      <div class="rating-row">
        <div class="review-meta"><?php echo $d['tanggal']; ?></div>
      </div>

      <div class="detail-teks3">
        <p>"<?php echo $d['pesan']; ?>"</p>
      </div>

      <div class="gbr-review">
      <?php
        $gambarArray = explode(',', $d['gambar']);
        foreach ($gambarArray as $gbr) {
          echo '<img src="uploads/' . $gbr . '" alt="No Img" style="max-width: 100px; margin: 5px;">';
        }
      ?>
    </div>

    </div>
  </div>
  <?php } ?>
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
              Contact 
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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script type="text/javascript" src="js/bootstrap.js"></script>
  <!-- owl slider -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
 
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->

  <script>
  $(document).ready(function(){
    $(".owl-carousel").owlCarousel({
      loop: true,
      margin: 20,
      nav: true, // Aktifkan tombol Prev dan Next
      navText: ['<span class="prev-btn">‹</span>', '<span class="next-btn">›</span>'],
      autoplay: true,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      responsive: {
        0: { items: 1 },
        600: { items: 1 },
        1000: { items: 1 }
      }
    });
  });
</script>
<!-- Chat Bot JS -->  <script src="CHAT_BOT/assets/goa-chatbot-embed.js"></script>
</body>

</html>
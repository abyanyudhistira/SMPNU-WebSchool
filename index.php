<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMPNU Bululawang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="stylendex.css">
  <style>
    /* Tambahkan efek hover pada dropdown items */
    .navbar .dropdown-item {
    position: relative;
    text-decoration: none;
    transition: color 0.4s ease;
}

.navbar .dropdown-item::before {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -3px;
    left: 50%; 
    background-color: #00712d;
    transition: width 0.4s ease, left 0.4s ease;
}

.navbar .dropdown-item:hover::before {
    width: 85%;
    left: 12px;
}

/* Efek saat tombol dropdown diaktifkan */
.navbar .dropdown-menu.show {
  animation: fadeIn 0.3s ease-in-out;
}

.footer {
    background-color: #00712d;
    color: white;
    padding: 20px;
    margin-left: -15px;
    margin-right: -10px;
  }


/* Animasi fade-in */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

  </style>
</head>
<?php
// Menentukan halaman yang aktif
$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';
?>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top custom-navbar">
    <div class="container">
      <a class="navbar-brand navbar-custom" href="index.php?page=beranda"
        class="<?= ($page == 'beranda') ? 'active' : '' ?>">
        <img src="images/logofooternu.png" style="width: 180px; height: auto;  padding-top: 4px;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle navbar-custom" href="#" id="aboutDropdown" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <b>Tentang Kami</b>
            </a>
            <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
              <li><a class="dropdown-item" href="index.php?page=sejarah" class="<?= ($page == 'sejarah') ? 'active' : ''
                ?>">Sejarah</a></li>
              <li><a class="dropdown-item" href="index.php?page=visimisi" class="<?= ($page == 'visimisi') ? 'active' : ''
                ?>">Visi dan Misi</a></li>
              <li><a class="dropdown-item" href="index.php?page=programsekolah" class="<?= ($page == 'programsekolah') ? 'active' : ''
                ?>">Program Sekolah</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle navbar-custom" href="#" id="managementDropdown" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <b>Manajemen</b>
            </a>
            <ul class="dropdown-menu" aria-labelledby="managementDropdown">
              <li><a class="dropdown-item" href="index.php?page=kesiswaan" class="<?= ($page == 'kesiswaan') ? 'active' : ''
                ?>">Kesiswaan</a></li>
              <li><a class="dropdown-item" href="index.php?page=sarpras" class="<?= ($page == 'sarpras') ? 'active' : ''
                ?>">Sarpras</a></li>
              <li><a class="dropdown-item" href="index.php?page=tatib" class="<?= ($page == 'tatib') ? 'active' : ''
                ?>">Tatib</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle navbar-custom" href="#" id="articlesDropdown" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <b>Artikel</b>
            </a>
            <ul class="dropdown-menu" aria-labelledby="articlesDropdown">
              <li><a class="dropdown-item" href="index.php?page=prestasi" class="<?= ($page == 'prestasi') ? 'active' : ''
                ?>">Prestasi</a></li>
              <li><a class="dropdown-item" href="index.php?page=berita" class="<?= ($page == 'berita') ? 'active' : ''
                ?>">Berita</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link navbar-custom" href="index.php?page=kontak" class="<?= ($page == 'kontak') ? 'active' : ''
              ?>"><b>Kontak</b></a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Hero Section -->
  <div class="hero">
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
      <!-- Indicators/dots -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
      </div>

      <!-- The slideshow/carousel -->
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="images/hero1.png" class="d-block w-100 hero1" alt="Slide 1">
          <div class="carousel-caption text-start">
            <div class="caption-left">
              <h5><strong>Welcome to <br> SMPNU Bululawang</h5></strong>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img src="images/hero2.jpg" class="d-block w-100 hero2" alt="Slide 2">
          <div class="carousel-caption text-start">
            <div class="caption-left">
              <h5><strong>Welcome to <br> SMPNU Bululawang</h5></strong>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img src="images/hero31.jpg" class="d-block w-100 hero3" alt="Slide 3">
          <div class="carousel-caption text-start">
            <div class="caption-left">
              <h5><strong>Welcome to <br> SMPNU Bululawang</h5></strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Konten Utama -->

  <div class="container-fluid" style="margin-top: 4.6em;">
    <div class="row">
      <div class="col">
        <?php
        isset($_GET["page"]) ? $page = $_GET["page"] : $page = "";
        if ($page == "beranda") {
          require_once "beranda.php";
        } elseif ($page == "sejarah") {
          require_once "sejarah.php";
        } elseif ($page == "visimisi") {
          require_once "visimisi.php";
        } elseif ($page == "programsekolah") {
          require_once "programsekolah.php";
        } elseif ($page == "kesiswaan") {
          require_once "kesiswaan.php";
        } elseif ($page == "sarpras") {
          require_once "sarpras.php";
        } elseif ($page == "prestasi_detail" && isset($_GET['id'])) {
          include "prestasi_detail.php";
        } elseif ($page == "tatib") {
          require_once "tatib.php";
        } elseif ($page == "prestasi") {
          require_once "prestasi.php";
        } elseif ($page == "berita") {
          require_once "berita.php";
        } elseif ($page == "kontak") {
          require_once "kontak.php";
        } elseif ($page == "prestasi1") {
          require_once "prestasi1.php";
        } elseif ($page == "prestasi2") {
          require_once "prestasi2.php";
        } elseif ($page == "prestasi3") {
          require_once "prestasi3.php";
        } elseif ($page == "prestasi4") {
          require_once "prestasi4.php";
        } elseif ($page == "prestasi5") {
          require_once "prestasi5.php";
        } elseif ($page == "prestasi6") {
          require_once "prestasi6.php";
        } elseif ($page == "berita_detail" && isset($_GET['id'])) {
          include "berita_detail.php";  
        } elseif ($page == "berita2") {
          require_once "berita2.php";
        } elseif ($page == "berita3") {
          require_once "berita3.php";
        } elseif ($page == "berita4") {
          require_once "berita4.php";
        } elseif ($page == "berita5") {
          require_once "berita5.php";
        } elseif ($page == "berita6") {
          require_once "berita6.php";
        } else {
          require_once "beranda.php";
        }
        ?>
      </div>
    </div>

    <!-- Footer Section -->
    <footer class="footer">
      <div class="containers">
        <!-- Logo and Title -->
        <div class="footer-logo">
          <img src="images/logofooternu.png" alt="SMP NU Bululawang Logo" class="logo">
        </div>

        <!-- Contact Information -->
        <div class="footer-contact">
          <h3>Contact Us</h3>
          <p><i class="fab fa-whatsapp"></i> WhatsApp: 0813 3550 0063</p>
          <p><i class="fas fa-phone"></i> Telephone: 0822 3446 4222</p>
          <p><i class="fas fa-envelope"></i> Email: smpnubu@gmail.com</p>
        </div>

        <!-- Address -->
        <div class="footer-address">
          <h3>Address</h3>
          <p><i class="fas fa-map-marker-alt"></i> Jl. Raya Bululawang No.22 Kec. Bululawang, Kab. Malang 65171</p>
          <a href="https://www.google.com/maps/place/SMP+NU+BULULAWANG+KAB.+MALANG/@-8.074761,112.641047,16z/data=!4m6!3m5!1s0x2dd627d2e91a35af:0x58c15152d562ad93!8m2!3d-8.0743305!4d112.6413692!16s%2Fg%2F11nylpx_z6?hl=id&entry=ttu&g_ep=EgoyMDI0MTExMC4wIKXMDSoASAFQAw%3D%3D"
            target="_blank">
            <button class="map-button">Lihat Maps</button>
          </a>
        </div>

        <!-- Social Media -->
        <div class="footer-social">
          <h3>Social Media</h3>
          <div class="social-icons">
            <a href="https://www.instagram.com/smpnubululawang?igsh=NGoxcTZ4dHplYnYw" target="_blank"><i
                class="fab fa-instagram"></i></a>
            <a href="https://www.facebook.com/profile.php?id=100082727212175&mibextid=ZbWKwL" target="_blank"><i
                class="fab fa-facebook"></i></a>
            <a href="https://www.youtube.com/@nubululawang45" target="_blank"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2024 SMP NU BULULAWANG. All Rights Reserved.</p>
        <p>Published by Kelompok 2</p>
      </div>
    </footer>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
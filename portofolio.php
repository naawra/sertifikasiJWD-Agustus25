<?php
session_start();
include "php/koneksi.php";
if (empty($_SESSION['username'])) {
  header("location: login.php?pesan=belum_login");
}

// include "php/koneksi.php"; // ngambil variabel $konek dari koneksi.php
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="css/style.css">
  <title>Portofolio AnitaNaura</title>
</head>

<body>
  <!-- menggunakan bootstarp (navbar) -->
  <nav class="navbar bg-body-tertiary fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"> <img src="img/logo anita naura.png" alt="logo" width="185" height="110" class="d-inline-block align-text"> AnitaNaura MUA</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
        aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
            <img src="img/logo anita naura.png" alt="logo" width="150" height="100" class="d-inline-block align-text">
            AnitaNaura MUA
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            <li class="nav-item">
              <a class="nav-link" href="index.php#tentang-kami">Tentang Kami</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php#visi-misi">Visi Misi</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php#layanan">Layanan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Portofolio</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#testimoni">Kata Mereka</a></li>
                <li><a class="dropdown-item" href="#galeri">Galeri</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#event-galeri">Event Galeri</a>
            </li>
            <li class="nav-item">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pricelist</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="https://bit.ly/PricelistWeddingAnitanaura_mua">Pricelist Wedding</a></li>
                <li><a class="dropdown-item" href="https://bit.ly/PricelistRegularAnitanaura_mua">Pricelist Regular</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php#kontak-kami">Kontak Kami</a>
            </li>
            <?php if (isset($_SESSION['status']) && $_SESSION['status'] == 'login'): ?>
              <a class="nav-link" href="profil.php">Profil</a>
              <a class="btn btn-warning mt-3" href="php/logout.php">Logout</a>
            <?php else: ?>
              <a class="btn btn-warning" href="login.php">Login</a>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
  </nav>
  <!-- end navbar -->

  <!-- konten utama dashboard make upnya -->
  <section id="hero" class="hero-section">
    <div class="container">
      <h1 class="display-4 fw-bold"> AnitaNaura MUA</h1>
      <p>Enhancing Your Natural Beauty with a Touch of Elegance</p>
      <a href="index.php#layanan" class="btn btn-primary btn-lg mt-3">Layanan Kami</a>
    </div>
  </section>

  <!-- galeri -->
  <div class="container">
    <center>
      <table id="galeri">
        <h2 style="margin-top: 40px;">Portofolio Kami</h2>
        <tr class="galery-row">
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-07-09 at 20.35.56.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wedding</p>
          </td>
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-07-09 at 20.35.57 (1).jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wedding</p>
          </td>
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-07-09 at 20.35.57.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wedding</p>
          </td>
        </tr>
        <tr class="galery-row">
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-07-09 at 20.38.15.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wedding Muslim</p>
          </td>
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-07-09 at 20.38.16.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wedding Muslim</p>
          </td>
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-07-09 at 20.38.15.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wedding Muslim</p>
          </td>
        </tr>
        <tr class="galery-row">
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-08-20 at 08.56.33.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Karnaval</p>
          </td>
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-08-20 at 08.56.33.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Karnaval</p>
          </td>
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-08-20 at 08.56.33.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Karnaval</p>
          </td>
        </tr>
        <tr class="galery-row">
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-08-20 at 08.58.02.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wisuda</p>
          </td>
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-08-20 at 08.58.02.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wisuda</p>
          </td>
          <td class="galery-data">
            <img src="img/WhatsApp Image 2025-08-20 at 08.58.02.jpeg" alt="wedding make up" height="450" width="320">
            <p>Make Up Wisuda</p>
          </td>
        </tr>
      </table>
    </center>
  </div>

  <!-- daftar klien -->
  <section id="testimoni" class="bg-light py-5">
    <div class="container">
      <h2 class="text-center mb-4">Kata Mereka</h2>
      <div class="d-flex align-items-center testimoni">
        <img width="70" height="90" class="me-2" src="https://plus.unsplash.com/premium_photo-1689551670902-19b441a6afde?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8d29tYW58ZW58MHwxfDB8fHww" alt="client 1">
        <a class="navbar-brand" href="">
          <span class="fs-3 fw-bold">Velina</span>
          <span class="fs-6 text-muted d-block">Make up dari Anitanaura MUA bener-bener bikin percaya diri. Hasilnya natural tapi tetap elegan, aku puas banget sama pelayanannya</span>
        </a>
      </div>
      <div class="d-flex align-items-center testimoni">
        <img width="70" height="90" class="me-2" src="data:image/jpeg;base64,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" alt="client 2">
        <a class="navbar-brand" href="">
          <span class="fs-3 fw-bold">Ruan</span>
          <span class="fs-6 text-muted d-block">MUA-nya ramah, ngerti banget kebutuhan klien. Aku request look simpel, hasilnya persis kayak yang aku mau</span>
        </a>
      </div>
      <div class="d-flex align-items-center testimoni">
        <img width="70" height="90" class="me-2" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIJDG7LLZ_2ZqU9-NkAkuHO_MsDyR1HG-zlw&s" alt="client 3">
        <a class="navbar-brand" href="">
          <span class="fs-3 fw-bold">Miskha</span>
          <span class="fs-6 text-muted d-block">Harga terjangkau dengan kualitas premium. Aku pasti bakal repeat order kalau ada event lagi.</span>
        </a>
      </div>
    </div>
  </section>

</body>

</html>
<?php
session_start();
include "php/koneksi.php";
// if (empty($_SESSION['username'])) {
//     header("location: login.php?pesan=belum_login");
// }

// include "php/koneksi.php"; // ngambil variabel $konek dari koneksi.php
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style.css">
    <title>AnitaNaura MUA</title>
</head>

<body>
    <!-- menggunakan bootstarp (navbar) -->
    <nav class="navbar bg-body-tertiary fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"> <img src="img/logo anita naura.png" alt="logo" width="185" height="110" class="d-inline-block align-text"> AnitaNaura MUA</a>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                </ul>
            </div>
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
                        <!-- Menyesuaikan href agar mengarah ke setiap bagian yang ada di halaman ini -->
                        <li class="nav-item">
                            <a class="nav-link" href="#tentang-kami">Tentang Kami</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#visi-misi">Visi Misi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#layanan">Layanan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Portofolio</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="portofolio.php#testimoni">Kata Mereka</a></li>
                                <li><a class="dropdown-item" href="portofolio.php#galeri">Galeri</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="portofolio.php">Event Galeri</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pricelist</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="https://bit.ly/PricelistWeddingAnitanaura_mua">Pricelist Wedding</a></li>
                                <li><a class="dropdown-item" href="https://bit.ly/PricelistRegularAnitanaura_mua">Pricelist Regular</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#kontak-kami">Kontak Kami</a>
                        </li>
                    </ul>
                    <?php if (isset($_SESSION['status']) && $_SESSION['status'] == 'login'): ?>
                        <a class="nav-link" href="profil.php">Profil</a>
                        <a class="btn btn-warning mt-3" href="php/logout.php">Logout</a>
                    <?php else: ?>
                        <a class="btn btn-warning" href="login.php">Login</a>
                    <?php endif; ?>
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
            <a href="#layanan" class="btn btn-primary btn-lg mt-3">Layanan Kami</a>
        </div>
    </section>

    <!-- untuk tentang kami (abot us) -->
    <section id="tentang-kami">
        <div class="container">
            <h2 class="text-center mb-4">Tentang Kami</h2>
            <div class="row align-items-center">
                <div class="col-md-5">
                    <img src="img/WhatsApp Image 2025-07-09 at 20.38.36.jpeg" class="img-fluid rounded" alt="foto makeUp" width="300" height="500">
                </div>
                <div class="col-md-5">
                    <p>Anitanaura_mua telah berdiri sejak tahun 2018. Kami berkomitmen menghadirkan riasan yang elegan, flawless, dan tahan lama untuk setiap momen spesial Anda.
                        <br><br>Dengan pengalaman lebih dari 5 tahun, kami telah dipercaya merias untuk berbagai acara penting seperti wedding, pre-wedding, lamaran, pawai, wisuda, hingga photoshoot profesional.
                        <br><br>Setiap sentuhan makeup kami disesuaikan dengan karakter dan kebutuhan klien, untuk menonjolkan kecantikan alami yang memikat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- visi misi -->
    <section id="visi-misi" class="bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Visi & Misi</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card p-4 h-100">
                        <h4>Visi</h4>
                        <p>Menjadi jasa make up terpercaya yang mampu memberikan hasil riasan elegan, natural, dan sesuai karakter setiap klien.</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card p-4 h-100">
                        <h4>Misi</h4>
                        <ul>
                            <li>Memberikan layanan make up profesional dengan hasil yang tahan lama.</li>
                            <li>Menyesuaikan riasan dengan karakter dan kebutuhan klien.</li>
                            <li>Menggunakan produk kosmetik berkualitas dan aman.</li>
                            <li>Mengutamakan kepuasan dan kenyamanan klien dalam setiap pelayanan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan">
        <div class="container">
            <h2 class="text-center mb-4">Layanan Rias yang Kami Tawarkan</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <div class="col">
                    <div class="card h-100 p-3 text-center">
                        <div class="card-body">
                            <h5>Make Up Wedding / Pengantin</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 p-3 text-center">
                        <div class="card-body">
                            <h5>Make Up Prewedding</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 p-3 text-center">
                        <div class="card-body">
                            <h5>Make Up Wisuda</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 p-3 text-center">
                        <div class="card-body">
                            <h5>Make Up Pesta / Acara Formal</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 p-3 text-center">
                        <div class="card-body">
                            <h5>Make Up Photoshoot</h5>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 p-3 text-center">
                        <div class="card-body">
                            <h5>Paket Keluarga & Bridesmaid</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="whyUs" class="bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Kenapa Kami?</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card p-4 h-100">
                        <h4>Profil</h4>
                        <ul>
                            <li>Griya Rias <span style="margin-left: 4px;">: AnitaNaura MUA</span></li>
                            <li>Bidang <span style="margin-left: 26px;">: Jasa rias dan Make Up Professional</li>
                            <li>Area <span style="margin-left: 41px;">: Kota Kediri sekitarnya</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card p-4 h-100">
                        <h4>Keunggulan</h4>
                        <ul>
                            <li>Tim make up artist berpengalaman.</li>
                            <li>Riasan tahan lama, natural, dan sesuai tren.</li>
                            <li>Menggunakan produk make up berkualitas premium.</li>
                            <li>Fleksibel sesuai permintaan klien.</li>
                            <li>Layanan ramah & profesional.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Kami Section -->
    <section id="kontak-kami">
        <div class="container text-center">
            <h2 class="mb-4">Kontak Kami</h2>
            <p>Untuk informasi lebih lanjut atau pemesanan, silakan hubungi kami melalui:</p>
            <iframe width="990px" class="border border-2 border-dark rounded p-3" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.877525135162!2d112.00171259999999!3d-7.802788699999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e785738eeba3d1f%3A0x8914d0a13ae91bc3!2sanitanaura%20mua!5e0!3m2!1sen!2sid!4v1755658161451!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">Lokasi Kami</iframe>
            <center>
                <a href="https://wa.me/6285888850922" class="btn btn-primary btn-lg mt-3 me-2">WhatsApp</a>
                <a href="https://instagram.com/anitanaura_mua" class="btn btn-dark btn-lg mt-3">Instagram</a>
            </center>
        </div>
    </section>
    </main>
    <!-- End Konten Utama -->

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; 2025 AnitaNaura MUA. All Rights Reserved.</p>
    </footer>


</body>

</html>
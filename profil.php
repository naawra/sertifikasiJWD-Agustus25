<?php
session_start();
include 'php/koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: login.php");
    exit();
}

// Ambil data user dari database berdasarkan session id
$username = $_SESSION['username'];
$sql = "SELECT * FROM user WHERE username = '$username'";
$result = mysqli_query($conn, $sql);
$user_data = mysqli_fetch_assoc($result);

// Set nilai default jika data tidak ditemukan
$full_name = isset($user_data['full_name']) ? htmlspecialchars($user_data['full_name']) : '';
$phone_number = isset($user_data['phone_number']) ? htmlspecialchars($user_data['phone_number']) : '';
$address = isset($user_data['address']) ? htmlspecialchars($user_data['address']) : '';
$profile_picture = isset($user_data['profile_picture']) ? htmlspecialchars($user_data['profile_picture']) : 'uploads/default_profile.png';

// Perbaikan: Hapus "../" dari path jika ada
if (strpos($profile_picture, '../') === 0) {
    $profile_picture = substr($profile_picture, 3);
}

$username = isset($user_data['username']) ? htmlspecialchars($user_data['username']) : 'Pengguna';

// Pesan sukses setelah update
$success_message = '';
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $success_message = 'Profil berhasil diupdate!';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - AnitaNaura MUA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F5F5F5;
        }

        /* Tambahkan margin-top pada container utama untuk mengatasi navbar fixed-top */
        .main-content {
            margin-top: 150px;
        }

        .profile-card {
            max-width: 800px;
        }

        .profile-pic {
            width: 150px;
            height: 150px;
            object-fit: cover;
        }
    </style>
</head>

<body>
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
                            <a class="nav-link" href="index.php#kontak-kami">Kontak Kami</a>
                        </li>
                        <?php if (isset($_SESSION['status']) && $_SESSION['status'] == 'login'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="profil.php">Profil</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-warning" href="php/logout.php">Logout</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="btn btn-warning" href="login.php">Login</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten utama dengan class baru -->
    <div class="main-content container d-flex justify-content-center">
        <div class="card profile-card">
            <div class="card-body">
                <h2 class="card-title text-center mb-4">Profil Saya</h2>

                <?php if ($success_message): ?>
                    <div class="alert alert-success text-center"><?php echo $success_message; ?></div>
                <?php endif; ?>

                <form action="php/addProfil.php" method="POST" enctype="multipart/form-data">
                    <div class="text-center mb-3">
                        <img src="<?php echo $profile_picture; ?>" class="profile-pic rounded-circle mb-2" alt="Foto Profil">
                        <label for="profile_picture" class="form-label d-block">Ubah Foto Profil</label>
                        <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Nama Pengguna</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo $username; ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $full_name; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label">Nomor HP</label>
                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo $phone_number; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control" id="address" name="address" rows="3"><?php echo $address; ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
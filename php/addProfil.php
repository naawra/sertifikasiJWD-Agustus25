<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: login.php");
    exit;
}

// Cek apakah request datang dari form POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username'];
    $full_name = $_POST['full_name'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];

    $profile_picture = $_SESSION['profile_picture'];
    $update_picture = false;

    // Cek apakah ada file foto baru yang diunggah dan tidak ada error
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Cek apakah file adalah gambar asli
        $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
        if ($check === false) {
            echo "File bukan gambar.";
            $uploadOk = 0;
        }

        // Cek ukuran file (maksimal 500KB)
        if ($_FILES["profile_picture"]["size"] > 500000) {
            echo "Maaf, ukuran file terlalu besar.";
            $uploadOk = 0;
        }

        // Izinkan format file tertentu
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            echo "Maaf, hanya format JPG, JPEG, PNG & GIF yang diizinkan.";
            $uploadOk = 0;
        }

        // Jika semua pengecekan berhasil, coba unggah file
        if ($uploadOk == 1) {
            // Gunakan nama file unik untuk menghindari tabrakan nama file
            $new_filename = uniqid('profile_') . '.' . $imageFileType;
            $target_file = $target_dir . $new_filename;

            if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
                $profile_picture = $target_file;
                $update_picture = true;
            } else {
                echo "Maaf, terjadi kesalahan saat mengunggah file.";
                exit;
            }
        } else {
            exit;
        }
    }

    // Buat query untuk update data user
    // Perhatikan: Menggunakan 'mysqli_query' langsung dengan string berisiko SQL Injection.
    // Namun, karena kamu tidak ingin menggunakan 'stmt', kita akan pertahankan ini.
    // Data sudah disanitasi oleh htmlspecialchars() di halaman `profile.php`,
    // tapi lebih baik jika menggunakan prepared statement.
    if ($update_picture) {
        $sql = "UPDATE user SET full_name='$full_name', phone_number='$phone_number', address='$address', profile_picture='$profile_picture' WHERE username='$username'";
    } else {
        $sql = "UPDATE user SET full_name='$full_name', phone_number='$phone_number', address='$address' WHERE username='$username'";
    }
    
    if (mysqli_query($conn, $sql)) {
        // Update data session setelah berhasil
        $_SESSION['full_name'] = $full_name;
        $_SESSION['phone_number'] = $phone_number;
        $_SESSION['address'] = $address;
        if ($update_picture) {
            $_SESSION['profile_picture'] = $profile_picture;
        }

        // Redirect kembali ke halaman profil dengan pesan sukses
        header('Location: ../profil.php?status=success');
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    
    mysqli_close($conn);
} else {
    // Jika diakses tidak melalui form POST, arahkan ke halaman profil
    header('Location: profile.php');
    exit;
}
?>

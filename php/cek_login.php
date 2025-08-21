<?php
session_start();
// menghubungkan dengan koneksi
// Pastikan path ke koneksi.php sudah benar.
// Jika cek_login.php di folder 'php', dan koneksi.php di luar, gunakan '../'
include 'koneksi.php';

// menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = $_POST['password'];

// menyeleksi data admin dengan username yang sesuai
// Gunakan prepared statement untuk keamanan
$stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$data = $stmt->get_result();

// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);

if ($cek > 0) {
    // Ambil data user dari hasil query
    $user_data = mysqli_fetch_assoc($data);
    
    // Verifikasi password yang diinputkan dengan password hash di database
    // Fungsi password_verify() akan membandingkan string password dengan hash
    if (password_verify($password, $user_data['password'])) {
        // Jika password cocok, set session dan redirect
        $_SESSION['id'] = $user_data['id'];
        $_SESSION['username'] = $user_data['username'];
        $_SESSION['status'] = "login";
        header("location:../index.php");
        exit();
    } else {
        // Password tidak cocok
        header("location:../login.php?pesan=gagal");
        exit();
    }
} else {
    // Username tidak ditemukan
    header("location:../login.php?pesan=gagal");
    exit();
}

// Tutup statement dan koneksi
$stmt->close();
$conn->close();
?>

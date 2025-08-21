<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Menghindari SQL Injection dengan prepared statement
    $stmt_check = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt_check->bind_param("s", $username);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // jika username sudah ada
        echo "Maaf, username sudah terdaftar. Silakan gunakan username lain.";
        exit;
    }

    $stmt_check->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = $conn->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
    $query->bind_param("ss", $username, $hashed_password);

    if ($query->execute()) {
        // Registrasi berhasil, arahkan ke halaman login
        header('Location: ../login.php?pesan=registrasi_sukses');
        exit;
    } else {
        echo "Error: " . $query->error;
    }

    $query->close();
}

// Tutup koneksi
$conn->close();

<?php
session_start(); // Memulai sesi

// Sertakan koneksi ke database
include 'connect.php';

// Cek apakah form login telah dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    // Validasi data input
    if (!$email || !$password) {
        die("Email dan Password harus diisi.");
    }

    // Bersihkan data
    $email = mysqli_real_escape_string($conn, $email);

    // Query untuk mengambil user berdasarkan email
    $query = "SELECT username, password FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    // Periksa apakah email ditemukan
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verifikasi password
        if (password_verify($password, $row['password'])) {
            // Set sesi login
            $_SESSION['username'] = $row['username'];

            // Redirect ke dashboard
            header("Location: dashboard_ortu.php");
            exit();
        } else {
            echo "Password salah.";
        }
    } else {
        echo "Email tidak terdaftar.";
    }
}

// Tutup koneksi database
mysqli_close($conn);
?>
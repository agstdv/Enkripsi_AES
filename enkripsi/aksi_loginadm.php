<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
ob_start();

include 'connect.php'; // koneksi ke database

// Cek apakah akun terkunci
if (isset($_SESSION['locked']) && time() < $_SESSION['locked']) {
    echo "<script>alert('Akun terkunci karena 3x gagal login. Coba lagi setelah 24 jam.'); window.location.href='loginadm.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo "<script>alert('Email dan Password harus diisi.'); window.location.href='loginadm.php';</script>";
        exit();
    }

    $email = mysqli_real_escape_string($conn, $email);

    // Ambil user berdasarkan email
    $query = "SELECT username, password FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verifikasi password dengan hash bcrypt
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            unset($_SESSION['login_attempts']);
            unset($_SESSION['locked']);
            header("Location: dashboard.php");
            exit();
        } else {
            // Password salah
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;

            if ($_SESSION['login_attempts'] >= 3) {
                $_SESSION['locked'] = time() + 86400; // Kunci 24 jam (86400 detik)
                echo "<script>alert('Akun terkunci karena 3x gagal login. Silakan coba lagi besok.'); window.location.href='loginadm.php';</script>";
                exit();
            } else {
                $sisa = 3 - $_SESSION['login_attempts'];
                echo "<script>alert('Password salah. Kesempatan tersisa: $sisa'); window.location.href='loginadm.php';</script>";
                exit();
            }
        }
    } else {
        echo "<script>alert('Email tidak terdaftar.'); window.location.href='loginadm.php';</script>";
        exit();
    }
}

mysqli_close($conn);
ob_end_flush();
?>

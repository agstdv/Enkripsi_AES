<?php
// Mengimpor file koneksi
include 'connect.php'; // Pastikan file koneksi sudah benar

// Ambil data dari form
$email = $_POST['email'];
$username = $_POST['username'];
$nama_lengkap = $_POST['nama_lengkap'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validasi password
if ($password !== $confirm_password) {
    die("Password dan konfirmasi password tidak cocok.");
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Siapkan dan jalankan query
$query = "INSERT INTO users (email, username, nama_lengkap, password) VALUES ('$email', '$username', '$nama_lengkap', '$hashed_password')";

// Eksekusi query dan cek hasilnya
if (mysqli_query($conn, $query)) {
    echo "Pendaftaran berhasil! Silakan <a href='halaman_login.php'>login</a>.";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Tutup koneksi
mysqli_close($conn);
?>
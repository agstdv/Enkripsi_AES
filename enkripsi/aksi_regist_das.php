<?php
session_start();
include 'connect.php'; // Pastikan koneksi sudah benar

// Cek jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form (POST)
    $nik = $_POST['nik'];
    $nama_ibu = $_POST['nama_ibu'];
    $no_hp = $_POST['no_hp'];
    $nama_anak = $_POST['nama_anak'];
    $tempat_tgl_lahir = $_POST['tempat_tgl_lahir'];
    $alamat = $_POST['alamat'];

    // Ambil email dan username dari GET
    $email = $_GET['email'];
    $username = $_GET['username'];

    // Siapkan query untuk memeriksa apakah email sudah terdaftar di tabel users
    $query_check_email = "SELECT id FROM users WHERE email = '$email' AND username = '$username'";
    $result_check_email = mysqli_query($conn, $query_check_email);

    if (mysqli_num_rows($result_check_email) > 0) {
        // Ambil user_id berdasarkan email
        $row = mysqli_fetch_assoc($result_check_email);
        $user_id = $row['id'];

        // Masukkan data ke tabel dashboard
        $query_insert_dashboard = "INSERT INTO dashboard (user_id, nik, nama_ibu, no_hp, nama_anak, tempat_tgl_lahir, alamat)
                                   VALUES ('$user_id', '$nik', '$nama_ibu', '$no_hp', '$nama_anak', '$tempat_tgl_lahir', '$alamat')";
        if (mysqli_query($conn, $query_insert_dashboard)) {
            echo "Pendaftaran data berhasil! Silakan <a href='halaman_login.php'>login</a>.";
        } else {
            echo "Gagal menyimpan data ke tabel dashboard.";
        }
    } else {
        echo "Email atau Username tidak terdaftar di tabel users.";
    }

    // Tutup koneksi
    mysqli_close($conn);
}
?>
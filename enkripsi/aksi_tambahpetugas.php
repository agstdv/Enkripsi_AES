<?php
include 'connect.php'; // Pastikan file koneksi database benar

// Ambil data dari form
$nama_petugas = $_POST['nama_petugas'];
$umur = $_POST['umur'];
$jabatan = $_POST['jabatan'];
$tahun_jabatan = $_POST['tahun_jabatan'];

// Query untuk menyimpan data
$query = "INSERT INTO petugas (nama_petugas, umur, jabatan, tahun_jabatan) 
          VALUES ('$nama_petugas', '$umur', '$jabatan', '$tahun_jabatan')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil disimpan.";
    header('Location: petugas.php'); // Redirect ke halaman Data Orangtua
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}
?>
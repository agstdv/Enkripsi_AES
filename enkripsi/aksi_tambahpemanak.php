<?php
include 'connect.php'; // Koneksi ke database

// Ambil data dari form
$nama_anak = $_POST['nama_anak'];
$tanggal = $_POST['tanggal'];
$berat_badan = $_POST['berat_badan'];
$ket_bb = $_POST['ket_bb'];
$tinggi_badan = $_POST['tinggi_badan'];
$ket_tb = $_POST['ket_tb'];

// Query insert data
$query = "INSERT INTO pengembangan_anak (nama_anak, tanggal, berat_badan, ket_bb, tinggi_badan, ket_tb) 
          VALUES ('$nama_anak', '$tanggal', '$berat_badan', '$ket_bb', '$tinggi_badan', '$ket_tb')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil ditambahkan!";
    header("Location: perkembangan.php"); // Kembali ke halaman utama
} else {
    echo "Gagal menambahkan data: " . mysqli_error($conn);
}
?>
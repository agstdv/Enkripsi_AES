<?php
include 'connect.php'; // Koneksi ke database

// Ambil data dari form
$nama_anak = $_POST['nama_anak'];
$tgl_imunisasi = $_POST['tgl_imunisasi'];
$imunisasi = $_POST['imunisasi'];
$vitamin = $_POST['vitamin'];

// Query insert data
$query = "INSERT INTO imunisasi (nama_anak, tgl_imunisasi, imunisasi, vitamin) 
          VALUES ('$nama_anak', '$tgl_imunisasi', '$imunisasi', '$vitamin')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil ditambahkan!";
    header("Location: imunisasi.php"); // Kembali ke halaman utama
} else {
    echo "Gagal menambahkan data: " . mysqli_error($koneksi);
}

<?php
include 'connect.php'; // Koneksi ke database

// Ambil data dari form
$id_daftar = $_POST['id_daftar'];
$nama_ibu = $_POST['nama_ibu'];
$nama_anak = $_POST['nama_anak'];
$tempat_tgl_lahir = $_POST['tempat_tgl_lahir'];
$umur = $_POST['umur'];
$jk = $_POST['jk'];

// Query insert data
$query = "INSERT INTO data_anak (id_daftar, nama_ibu, nama_anak, tempat_tgl_lahir, umur, jk) 
          VALUES ('$id_daftar', '$nama_ibu', '$nama_anak', '$tempat_tgl_lahir', '$umur', '$jk')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil ditambahkan!";
    header("Location: DataAnak.php"); // Kembali ke halaman utama
} else {
    echo "Gagal menambahkan data: " . mysqli_error($conn);
}
?>
<?php
include "connect.php";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_petugas = $_POST['nama_petugas'];
    $umur = $_POST['umur'];
    $jabatan = $_POST['jabatan'];
    $tahun_jabatan = $_POST['tahun_jabatan'];


    $query = "UPDATE petugas SET umur = '$umur', jabatan = '$jabatan', tahun_jabatan = '$tahun_jabatan' WHERE nama_petugas = '$nama_petugas'";


    if (mysqli_query($conn, $query)) {
        echo "Data berhasil disimpan.";
        header('Location: petugas.php');
        exit;
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}

// Tutup koneksi
mysqli_close($conn);
?>
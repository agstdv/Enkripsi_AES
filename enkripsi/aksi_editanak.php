<?php
include "connect.php";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id_daftar = $_POST['id_daftar'];
    $nama_ibu = $_POST['nama_ibu'];
    $nama_anak = $_POST['nama_anak'];
    $tempat_tgl_lahir = $_POST['tempat_tgl_lahir'];
    $umur = $_POST['umur'];
    $jk = $_POST['jk'];


    $query = "UPDATE data_anak SET nama_ibu = '$nama_ibu', nama_anak = '$nama_anak', tempat_tgl_lahir = '$tempat_tgl_lahir',  umur ='$umur', jk = '$jk' WHERE id_daftar = '$id_daftar'";


    if (mysqli_query($conn, $query)) {
        echo "Data berhasil disimpan.";
        header('Location: DataAnak.php');
        exit;
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}

// Tutup koneksi
mysqli_close($conn);
?>
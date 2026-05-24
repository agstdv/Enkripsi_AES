<?php
include "connect.php";

$nama_petugas = $_GET['nama_petugas'];
$umur = $_GET['umur'];
$jabatan = $_GET['jabatan'];
$tahun_jabatan = $_GET['tahun_jabatan'];

$query = "DELETE FROM petugas WHERE nama_petugas = '$nama_petugas'";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil disimpan.";
    header('Location: petugas.php');
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}
?>
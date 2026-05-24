<?php
include "connect.php";

$id_daftar = $_GET['id_daftar'];
$nama_ibu = $_GET['nama_ibu'];
$nama_anak = $_GET['nama_anak'];
$tempat_tgl_lahir = $_GET['tempat_tgl_lahir'];
$umur = $_GET['umur'];
$jk = $_GET['jk'];

$query = "DELETE FROM data_anak WHERE id_daftar = '$id_daftar'";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil disimpan.";
    header('Location: dataanak.php');
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}
?>
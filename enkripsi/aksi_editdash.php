<?php
include 'connect.php';

$username = $_POST['username'];
$nik = aes_encrypt($_POST['nik']);
$nama_ibu = aes_encrypt($_POST['nama_ibu']);
$no_hp = aes_encrypt($_POST['no_hp']);
$nama_anak = $_POST['nama_anak'];
$tempat_tgl_lahir = aes_encrypt($_POST['tempat_tgl_lahir']);
$alamat = aes_encrypt($_POST['alamat']);

$query = "UPDATE dashboard 
          SET nik='$nik', nama_ibu='$nama_ibu', no_hp='$no_hp', nama_anak='$nama_anak', 
              tempat_tgl_lahir='$tempat_tgl_lahir', alamat='$alamat' 
          WHERE username='$username'";

if (mysqli_query($conn, $query)) {
    header("Location: dataortu.php");
} else {
    echo "Gagal mengedit data.";
}
?>

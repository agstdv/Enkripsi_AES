<?php
include "connect.php";


if (isset($_POST['id_anak'])) {
    $nama_anak = $_POST['nama_anak'];
    $tanggal = $_POST['tanggal'];
    $berat_badan = $_POST['berat_badan'];
    $ket_bb = $_POST['ket_bb'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $ket_tb = $_POST['ket_tb'];

    $query = "UPDATE pengembangan_anak 
              SET  tanggal='$tanggal', berat_badan='$berat_badan', 
                  ket_bb='$ket_bb', tinggi_badan='$tinggi_badan', ket_tb='$ket_tb' 
              WHERE nama_anak='$nama_anak'";
}
if (mysqli_query($conn, $query)) {
    echo "Data berhasil disimpan.";
    header('Location: perkembangan.php');
    exit;
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}


// Tutup koneksi
mysqli_close($conn);
?>
?>
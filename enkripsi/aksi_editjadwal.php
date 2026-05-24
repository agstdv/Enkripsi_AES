<?php
include "connect.php";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $hari = $_POST['hari'];
    $tgl = $_POST['tgl'];
    $tempat = $_POST['tempat'];
    $waktu = $_POST['waktu'];


    $query = "UPDATE jadwal SET tgl = '$tgl', tempat = '$tempat', waktu = '$waktu' WHERE hari = '$hari'";


    if (mysqli_query($conn, $query)) {
        echo "Data berhasil disimpan.";
        header('Location: jadwal.php');
        exit;
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}

// Tutup koneksi
mysqli_close($conn);
?>
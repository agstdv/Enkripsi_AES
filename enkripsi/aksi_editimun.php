<?php
include "connect.php";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_anak = $_POST['nama_anak'];
    $tgl_imunisasi = $_POST['tgl_imunisasi'];
    $imunisasi = $_POST['imunisasi'];
    $vitamin = $_POST['vitamin'];


    $query = "UPDATE imunisasi
                SET  tgl_imunisasi='$tgl_imunisasi', imunisasi='$imunisasi', vitamin='$vitamin'
            WHERE nama_anak='$nama_anak'";

    if (mysqli_query($conn, $query)) {
        echo "Data berhasil disimpan.";
        header('Location: imunisasi.php');
        exit;
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}

// Tutup koneksi
mysqli_close($conn);
?>
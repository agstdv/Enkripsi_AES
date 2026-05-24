<?php
include 'connect.php';

$encrypted = $_POST['data'] ?? '';
$result = aes_decrypt($encrypted);
echo $result ?: 'Gagal dekripsi';
?>

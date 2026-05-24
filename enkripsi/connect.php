<?php
$conn = mysqli_connect("localhost", "root", "", "posyandu_web");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function aes_encrypt($data, $key = '12345678901234567890123456789012') {
    $cipher = "aes-256-cbc";
    $iv_len = openssl_cipher_iv_length($cipher);
    $iv = openssl_random_pseudo_bytes($iv_len);
    $encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
    return base64_encode($iv . $encrypted);
}

function aes_decrypt($data, $key = '12345678901234567890123456789012') {
    $cipher = "aes-256-cbc";
    $data = base64_decode($data);
    $iv_len = openssl_cipher_iv_length($cipher);

    if (strlen($data) < $iv_len) return false;

    $iv = substr($data, 0, $iv_len);
    $encrypted = substr($data, $iv_len);
    return openssl_decrypt($encrypted, $cipher, $key, 0, $iv);
}
?>

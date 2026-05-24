<?php
session_start();
$show_locked_msg = false;

if (isset($_SESSION['locked']) && time() < $_SESSION['locked']) {
    $show_locked_msg = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas Posyandu</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="logo">
        <img src="https://1.bp.blogspot.com/-7q_IogOnUHo/YNHgD0ioCSI/AAAAAAAAInM/MXO6tYZM5J0PGzV7a9Wa6oJMaRRuxHD6gCLcBGAsYHQ/s16000/logo-posyandu.png"
             alt="Posyandu Logo">
    </div>

    <h1>Login Petugas Posyandu wow</h1>

    <?php if ($show_locked_msg): ?>
        <p style="color: red; text-align: center;">
            Akun Anda terkunci selama 24 jam karena 3x gagal login.<br>
            Silakan coba lagi nanti.
        </p>
    <?php endif; ?>

    <section class="content">
        <form action="aksi_loginadm.php" method="POST">
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" placeholder="Masukkan Email" required><br><br>

            <label for="password">Passwordwwww:</label><br>
            <input type="password" name="password" id="password" placeholder="Masukkan Password" required><br><br>

            <button type="submit" class="btn">Login</button>
        </form>
    </section>
</body>
</html>

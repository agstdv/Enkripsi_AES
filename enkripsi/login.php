<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="login.css"> <!-- CSS terpisah -->
</head>

<body>
    <div class="logo">
        <img src="https://1.bp.blogspot.com/-7q_IogOnUHo/YNHgD0ioCSI/AAAAAAAAInM/MXO6tYZM5J0PGzV7a9Wa6oJMaRRuxHD6gCLcBGAsYHQ/s16000/logo-posyandu.png"
            alt="Posyandu Logo">
    </div>
    <h1>Login Pengguna Posyandu</h1>
    <section class="content">
        <form action="aksi_login.php" method="POST">
            <label for="email">Email:</label><br>
            <input type="text" name="email" id="email" placeholder="Masukkan Email" required><br><br>

            <label for="password">Passworrrrrd:</label><br>
            <input type="password" name="password" id="password" placeholder="Masukkan Password" required><br><br>

            <button type="submit" class="btn">Login</button>
        </form>
    </section>
</body>

</html>
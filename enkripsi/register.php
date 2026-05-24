<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pendaftaran</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="Halamanregister.css"> <!-- CSS terpisah -->
    <script src="posyandu.js" defer></script>
</head>

<body>
    <nav class="sidebar">
        <div class="logo">
            <img src="https://1.bp.blogspot.com/-7q_IogOnUHo/YNHgD0ioCSI/AAAAAAAAInM/MXO6tYZM5J0PGzV7a9Wa6oJMaRRuxHD6gCLcBGAsYHQ/s16000/logo-posyandu.png"
                alt="Posyandu Logo">
        </div>
    </nav>
    <main class="main-content">
        <header class="page-header">
            <h2>Daftar Akun Baru</h2>
            <p>Silakan isi form di bawah ini untuk mendaftar.</p>
        </header>
        <section class="content">
            <form action="aksi_register.php" method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Masukan Username" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email" placeholder="Masukan Email" required>
                </div>
                <div class="form-group">
                    <label for="nama_lengkap">Nama lengkap:</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukan Nama lengkap"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" maxlength="8" placeholder="Masukan Password"
                        required>
                    <span class="toggle-password" onclick="togglePassword('password')">👁️</span><br><br>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" maxlength="8"
                        placeholder="Konfirmasi Password" required>
                    <span class="toggle-password" onclick="togglePassword('confirm_password')">👁️</span><br><br>
                </div>
                <button type="submit" class="btn">Daftar</button>
            </form>
            <div class="login-info">
                <p>Sudah punya akun? <a href="halaman_login.php">Login di sini</a></p>
            </div>
        </section>
    </main>
    </div>

    <script>
        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const passwordType = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', passwordType);
        }
    </script>
</body>

</html>
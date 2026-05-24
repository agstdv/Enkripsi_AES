<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Posyandu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="Dashboard.css"> <!-- CSS terpisah -->
</head>

<body>
    <div class="container">
        <!-- Sidebar Menu -->
        <nav class="sidebar">
            <div class="logo">
                <img src="https://1.bp.blogspot.com/-7q_IogOnUHo/YNHgD0ioCSI/AAAAAAAAInM/MXO6tYZM5J0PGzV7a9Wa6oJMaRRuxHD6gCLcBGAsYHQ/s16000/logo-posyandu.png"
                    alt="Posyandu Logo">
            </div>
            <ul class="menu">
                <li><a href="Dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li><a href="petugas.php"><i class="fas fa-user-nurse"></i> Petugas</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            </ul>
        </nav>
        <!-- Main Dashboard Content -->
        <main class="main-content">
            <h1>Dashboard</h1>
            <h2>Halo admin!</h2>
            <div class="cards">
                <div class="card">
                    <a href="perkembangan.php">
                        <i class="fas fa-baby"></i>
                        <h3>Perkembangan Anak</h3>
                        <p>2</p>
                    </a>
                </div>
                <div class="card">
                    <a href="Imunisasi.php">
                        <i class="fas fa-heart"></i>
                        <h3>Imunisasi</h3>
                        <p>1</p>
                    </a>
                </div>
                <div class="card">
                    <a href="DataOrtu.php">
                        <i class="fas fa-users"></i>
                        <h3>Data Orangtua</h3>
                        <p>1</p>
                    </a>
                </div>
                <div class="card">
                    <a href="DataAnak.php">
                        <i class="fas fa-child"></i>
                        <h3>Data Anak</h3>
                        <p>1</p>
                    </a>
                </div>
            </div>

            <!-- Form Input Data -->
            <div class="form-section">
                <?php
                // Koneksi database
                include 'connect.php';
                $query = mysqli_query($conn, "SELECT * FROM dashboard ");
                ?>
                <h2>Form Pendaftaran Pengguna</h2>
                <p>Form Pendaftaran baru digunakan untuk menginput data orang tua yang belum sama sekali didaftarkan
                    pada aplikasi.</p>
                <form action="aksi_tambahdash.php" method="POST">
                    <div class="form-columns">
                        <div class="form-left">
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" id="username" name="username" placeholder="Masukan Username"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="nik">NIK</label>
                                <input type="text" id="nik" name="nik" placeholder="NIK" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_ibu">Nama Ibu</label>
                                <input type="text" id="nama_ibu" name="nama_ibu" placeholder="Nama Ibu" required>
                            </div>
                            <div class="form-group">
                                <label for="no_hp">No Handphone</label>
                                <input type="text" id="no_hp" name="no_hp" placeholder="No Handphone" required>
                            </div>
                        </div>
                        <div class="form-right">
                            <div class="form-group">
                                <label for="nama_anak">Nama Anak</label>
                                <input type="text" id="nama_anak" name="nama_anak" placeholder="Nama Anak" required>
                            </div>
                            <div class="form-group">
                                <label for="tempat_tgl_lahir">Tempat, Tanggal Lahirr</label>
                                <input type="text" id="tempat_tgl_lahir" name="tempat_tgl_lahir"
                                    placeholder="Masukkan Tempat, tgl lahir" required>
                            </div>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <input type="text" id="alamat" name="alamat" placeholder="Masukkan Alamat" required>
                            </div>
                            <div class="form-group">
                                <label for="user_id">User ID</label>
                                <input type="text" id="user_id" name="user_id" placeholder="Masukkan User Id" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit">Submit</button>
                </form>
            </div>

        </main>
    </div>
</body>

</html>
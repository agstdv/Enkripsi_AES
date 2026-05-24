<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Posyandu - Data Ortu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="ortu2.css" />
</head>

<body>
    <div class="container">
        <!-- Sidebar Menu -->
        <nav class="sidebar">
            <div class="logo">
                <img src="https://1.bp.blogspot.com/-7q_IogOnUHo/YNHgD0ioCSI/AAAAAAAAInM/MXO6tYZM5J0PGzV7a9Wa6oJMaRRuxHD6gCLcBGAsYHQ/s16000/logo-posyandu.png"
                    alt="Posyandu Logo" />
            </div>
            <ul class="menu">
                <li>
                    <a href="Dashboard_ortu.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a>
                </li>
                <li>
                    <a href="Jadwal_ortu.php"><i class="fas fa-calendar-alt"></i> Jadwal</a>
                </li>
                <li>
                    <a href="petugas_ortu.php"><i class="fas fa-user-nurse"></i> Petugas</a>
                </li>
                <li>
                    <a href="Artikel_ortu.php"><i class="fas fa-file-alt"></i> Artikel</a>
                </li>
                <li>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <h1>Data Orang Tua</h1>
            <h2>Berikut adalah informasi data milik orang tua</h2>
            <div class="breadcrumb">
                <a href="Dashboard_ortu.php">Dashboard</a> / <span>Data Orang Tua</span>
            </div>

            <div class="data-table">
                <div class="table-controls">
                    <select>
                        <option>10</option>
                        <option>20</option>
                        <option>50</option>
                    </select>
                    Entries per Page
                    <input type="text" placeholder="Search..." class="search-bar" />
                </div>
                <table border="1">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>NIK</th>
                            <th>Nama Ibu</th>
                            <th>No Handphone</th>
                            <th>Nama Anak</th>
                            <th>Tempat, Tanggal Lahir</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'connect.php'; // Koneksi database
                        $query = mysqli_query($conn, "SELECT * FROM dashboard");
                        while ($row = mysqli_fetch_array($query)) {
                            ?>
                            <tr>
                                <td><?= $row['username']; ?></td>
                                <td><?= $row['nik']; ?></td>
                                <td><?= $row['nama_ibu']; ?></td>
                                <td><?= $row['no_hp']; ?></td>
                                <td><?= $row['nama_anak']; ?></td>
                                <td><?= $row['tempat_tgl_lahir']; ?></td>
                                <td><?= $row['alamat']; ?></td>

                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                <div class="footer">Showing 1 to 2 of 2 entries</div>
            </div>
            <footer>
                <p>2024 &copy; posyandu | Created by Kelompok 3</p>
            </footer>
        </div>
    </div>


</body>

</html>
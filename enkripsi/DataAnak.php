<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posyandu - Data Anak</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="DataAnak.css">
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
                <li><a href="Jadwal.php"><i class="fas fa-calendar-alt"></i> Jadwal</a></li>
                <li><a href="petugas.php"><i class="fas fa-user-nurse"></i> Petugas</a></li>
                <li><a href="Artikel.php"><i class="fas fa-file-alt"></i> Artikel</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            </ul>
        </nav>

        <!-- Main Dashboard Content -->
        <main class="main-content">
            <h1>Data Anak</h1>
            <h2>Berikut adalah informasi data milik anak</h2>
            <div class="breadcrumb">
                <a href="Dashboard.php">Dashboard</a> / <span>Data Anak</span>
            </div>
            <button class="upload-button" onclick="openModal('tambah')">+ Tambah Data</button>
            <div class="data-table">
                <div class="table-controls">
                    <select>
                        <option>10</option>
                        <option>20</option>
                        <option>50</option>
                    </select>
                    Entries per page
                    <input type="text" placeholder="Search..." class="search-bar">
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID Terdaftar</th>
                            <th>Ibu</th>
                            <th>Anak</th>
                            <th>Tempat Tgl Lahir</th>
                            <th>Umur</th>
                            <th>Jenis Kelamin</th>
                            <th>Grafik</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'connect.php'; // Koneksi database
                        $query = mysqli_query($conn, "SELECT * FROM data_anak");
                        while ($row = mysqli_fetch_array($query)) {
                            ?>
                            <tr>
                                <td><?= $row['id_daftar']; ?></td>
                                <td><?= $row['nama_ibu']; ?></td>
                                <td><?= $row['nama_anak']; ?></td>
                                <td><?= $row['tempat_tgl_lahir']; ?></td>
                                <td><?= $row['umur']; ?></td>
                                <td><?= $row['jk']; ?></td>
                                <td><button class="btn-grafik"> <a href="perkembangan.php"> Perkembangan Anak</a></button>
                                <td>
                                    <button class='btn-edit'
                                        onclick="openModal('edit', '<?= $row['id_daftar']; ?>', '<?= $row['nama_ibu']; ?>', '<?= $row['nama_anak']; ?>', '<?= $row['tempat_tgl_lahir']; ?>', '<?= $row['umur']; ?>', '<?= $row['jk']; ?>')">Edit</button>
                                    <form action="aksi_hapusanak.php" method="GET" style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus jadwal?')">
                                        <input type="hidden" name="id_daftar" value="<?= $row['id_daftar']; ?>">
                                        <button type="submit" class="btn-hapus">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                <div class="footer">
                    Showing 1 to 2 of 2 entries
                </div>
            </div>

            <!-- Add Modal -->
            <div id="modalTambah" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal('tambah')">&times;</span>
                    <h2>Form Tambah Data Anak</h2>
                    <form action="aksi_tambahanak.php" method="post">
                        <label for="id_daftar">ID Terdaftar</label>
                        <input type="text" maxlength="10" id="id_daftar" name="id_daftar" required>

                        <label for="nama_ibu">Nama Ibu</label>
                        <input type="text" id="nama_ibu" name="nama_ibu" required>

                        <label for="nama_anak"> Nama Anak</label>
                        <input type="text" id="nama_anak" name="nama_anak" required>

                        <label for="tempat_tgl_lahir">Tempat, Tgl Lahir</label>
                        <input type="text" id="tempat_tgl_lahir" name="tempat_tgl_lahir" required>

                        <label for="umur">Umur</label>
                        <input type="text" id="umur" name="umur" required>

                        <label for="jl">Jenis Kelamin</label>
                        <input type="text" id="jk" name="jk" required>

                        <div class="buttons">
                            <button type="button" class="btn-close" onclick="closeModal('tambah')">Tutup</button>
                            <button type="submit" class="btn-update">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Edit -->
            <div id="modalEdit" class="modal">
                <div class="modal-content">
                    <span class="close-button" onclick="closeModal('edit')">&times;</span>
                    <h3>Form Edit Data Anak Posyandu</h3>
                    <form action="aksi_editanak.php" method="post">
                        <input type="hidden" id="edit_id_anak" name="id_anak">
                        <div class="form-group">
                            <label for="edit_id_daftar">ID Daftar:</label>
                            <input type="text" id="edit_id_daftar" name="id_daftar" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_nama_ibu">Nama Ibu</label>
                            <input type="text" id="edit_nama_ibu" name="nama_ibu" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_nama_anak">Nama Anak</label>
                            <input type="text" id="edit_nama_anak" name="nama_anak" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_tempat_tgl_lahir">Tempat, Tanggal Lahir</label>
                            <input type="text" id="edit_tempat_tgl_lahir" name="tempat_tgl_lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_umur">Umur</label>
                            <input type="text" id="edit_umur" name="umur" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_jk">Jenis Kelamin</label>
                            <input type="text" id="edit_jk" name="jk" required>
                        </div>
                        <button type="submit">Simpan </button>
                    </form>
                </div>
            </div>

            <footer>
                <p>2023 © Posyandu | Create by <span class="author">Kelompok 3</span></p>
            </footer>
        </main>
    </div>

    <script>
        function openModal(type, id_daftar, nama_ibu, nama_anak, tempat_tgl_lahir, umur, jk) {
            if (type === 'tambah') {
                document.getElementById("modalTambah").style.display = "flex"; // Show add modal
            } else if (type === 'edit') {
                document.getElementById("modalEdit").style.display = "flex"; // Show edit modal
                // Fill edit modal form with data
                document.getElementById("edit_id_daftar").value = id_daftar; // Ganti id_daftar dengan edit_id_daftar
                document.getElementById("edit_nama_ibu").value = nama_ibu; // Ganti nama_ibu dengan edit_nama_ibu
                document.getElementById("edit_nama_anak").value = nama_anak; // Ganti nama_anak dengan edit_nama_anak
                document.getElementById("edit_tempat_tgl_lahir").value = tempat_tgl_lahir; // Ganti tempat_tgl_lahir dengan edit_tempat_tgl_lahir
                document.getElementById("edit_umur").value = umur; // Ganti umur dengan edit_umur
                document.getElementById("edit_jk").value = jk; // Ganti jk dengan edit_jk
            }
        }

        // Function to close modal
        function closeModal(type) {
            if (type === 'tambah') {
                document.getElementById("modalTambah").style.display = "none"; // Hide add modal
            } else if (type === 'edit') {
                document.getElementById("modalEdit").style.display = "none"; // Hide edit modal
            }
        }

        // Close modal if user clicks outside of modal
        window.addEventListener("click", function (event) {
            const modalTambah = document.getElementById("modalTambah");
            const modalEdit = document.getElementById("modalEdit");
            if (modalTambah && event.target === modalTambah) {
                modalTambah.style.display = "none";
            }
            if (modalEdit && event.target === modalEdit) {
                modalEdit.style.display = "none";
            }
        });
    </script>
</body>

</html>
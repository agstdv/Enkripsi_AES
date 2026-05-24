<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Posyandu - Petugas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="petugas.css" />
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
                <li><a href="Dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li><a href="Petugas.php" class="active"><i class="fas fa-user-nurse"></i> Petugas</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <h1>Data Petugas</h1>
            <h2>Berikut adalah informasi data petugas</h2>
            <div class="breadcrumb">
                <a href="Dashboard.php">Dashboard</a> / <span>Petugas</span>
            </div>
            <button class="upload-button" onclick="openModal('tambah')">+Tambah Data</button>
            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Petugas</th>
                            <th>Umur</th>
                            <th>Jabatan</th>
                            <th>Tahun Jabatan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Koneksi database
                        include 'connect.php';
                        $query = mysqli_query($conn, "SELECT * FROM petugas");
                        while ($row = mysqli_fetch_array($query)) {
                            ?>
                            <tr>
                                <td><?= $row['nama_petugas']; ?></td>
                                <td><?= $row['umur']; ?></td>
                                <td><?= $row['jabatan']; ?></td>
                                <td><?= $row['tahun_jabatan']; ?></td>
                                <td>
                                    <button class='btn-edit'
                                        onclick="openModal('edit', <?= $row['id_petugas']; ?>, '<?php echo $row['nama_petugas']; ?>', <?= $row['umur']; ?>, '<?php echo $row['jabatan']; ?>', <?= $row['tahun_jabatan']; ?>)">Edit</button>

                                    <!-- Form hapus -->
                                    <form action="aksi_hapuspetugas.php" method="GET" style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus petugas?')">
                                        <input type="hidden" name="nama_petugas" value="<?= $row['nama_petugas']; ?>">
                                        <button type="submit" class="btn-hapus">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <footer>
                <p>2024 © posyandu | Create by <span class="author">Kelompok 3</span></p>
            </footer>
        </div>

    </div>

    <!-- Modal Form for Adding Data -->
    <div id="modalTambah" class="modal">
        <div class="modal-content">
            <h2>Form Tambah Data Petugas</h2>
            <form action="aksi_tambahpetugas.php" method="POST">
                <label for="nama_petugas">Nama Petugas</label>
                <input type="text" id="nama_petugas" name="nama_petugas" required>
                <label for="umur">Umur</label>
                <input type="number" id="umur" name="umur" required />
                <label for="jabatan">Jabatan</label>
                <input type="text" id="jabatan" name="jabatan" required />
                <label for="tahun_jabatan">Tahun Jabatan</label>
                <input type="number" id="tahun_jabatan" name="tahun_jabatan" required />
                <div class="buttons">
                    <button type="button" class="close-btn" onclick="closeModal('tambah')">Tutup</button>
                    <button type="submit" class="save-btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Form for Editing Data -->
    <div id="modalEdit" class="modal">
        <div class="modal-content">
            <h2>Form Edit Data Petugas</h2>
            <form action="aksi_editpetugas.php" method="POST">
                <input type="hidden" name="id_petugas" id="edit_id_petugas">
                <label for="edit_nama_petugas">Nama Petugas</label>
                <input type="text" id="edit_nama_petugas" name="nama_petugas" required>
                <label for="edit_umur">Umur</label>
                <input type="number" id="edit_umur" name="umur" required>
                <label for="edit_jabatan">Jabatan</label>
                <input type="text" id="edit_jabatan" name="jabatan" required>
                <label for="edit_tahun_jabatan">Tahun Jabatan</label>
                <input type="number" id="edit_tahun_jabatan" name="tahun_jabatan" required>
                <div class="buttons">
                    <button type="button" class="close-btn" onclick="closeModal('edit')">Tutup</button>
                    <button type="submit" class="save-btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fungsi untuk membuka modal
        function openModal(type, id_petugas, nama_petugas, umur, jabatan, tahun_jabatan) {
            if (type === 'tambah') {
                document.getElementById("modalTambah").style.display = "flex"; // Menampilkan modal tambah
            } else if (type === 'edit') {
                document.getElementById("modalEdit").style.display = "flex"; // Menampilkan modal edit
                // Mengisi data ke dalam form modal edit
                document.getElementById("edit_id_petugas").value = id_petugas;
                document.getElementById("edit_nama_petugas").value = nama_petugas;
                document.getElementById("edit_umur").value = umur;
                document.getElementById("edit_jabatan").value = jabatan;
                document.getElementById("edit_tahun_jabatan").value = tahun_jabatan;
            }
        }

        // Fungsi untuk menutup modal
        function closeModal(type) {
            if (type === 'tambah') {
                document.getElementById("modalTambah").style.display = "none"; // Menyembunyikan modal tambah
            } else if (type === 'edit') {
                document.getElementById("modalEdit").style.display = "none"; // Menyembunyikan modal edit
            }
        }

        // Menutup modal jika user mengklik di luar konten modal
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
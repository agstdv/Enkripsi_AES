<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Posyandu - Data Perkembangan Anak</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="perkembangan.css" />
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
                <li><a href="Petugas.php"><i class="fas fa-user-nurse"></i> Petugas</a></li>
                <li><a href="Artikel.php"><i class="fas fa-file-alt"></i> Artikel</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <h1>Data Perkembangan Anak</h1>
            <h2>Berikut adalah informasi perkembangan anak</h2>
            <div class="breadcrumb">
                <a href="Dashboard.php">Dashboard</a> / <span>Data Perkembangan Anak</span>
            </div>
            <button class="upload-button" onclick="openModal('tambah')">+Tambah Data</button>

            <div class="data-table">
                <div class="table-controls">
                    <select>
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                    Entries per Page
                    <input type="search" placeholder="Search..." class="search-bar">
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Anak</th>
                            <th>Tanggal Posyandu</th>
                            <th>Berat Badan (Kg)</th>
                            <th>Ket Berat Badan</th>
                            <th>Tinggi Badan (Cm)</th>
                            <th>Ket Tinggi Badan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Koneksi database
                        include 'connect.php';
                        $query = mysqli_query($conn, "SELECT * FROM pengembangan_anak");
                        while ($row = mysqli_fetch_array($query)) {
                            ?>
                            <tr>
                                <td><?= $row['nama_anak']; ?></td>
                                <td><?= $row['tanggal']; ?></td>
                                <td><?= $row['berat_badan']; ?></td>
                                <td><?= $row['ket_bb']; ?></td>
                                <td><?= $row['tinggi_badan']; ?></td>
                                <td><?= $row['ket_tb']; ?></td>
                                <td>
                                    <button class='btn-edit'
                                        onclick="openModal('edit', '<?= $row['nama_anak']; ?>', '<?= $row['tanggal']; ?>', '<?= $row['berat_badan']; ?>', '<?= $row['ket_bb']; ?>', '<?= $row['tinggi_badan']; ?>', '<?= $row['ket_tb']; ?>')">Edit</button>
                                    <form action="aksi_hapusanak.php" method="GET" style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus jadwal?')">
                                        <input type="hidden" name="nama_anak" value="<?= $row['nama_anak']; ?>">
                                        <button type="submit" class="btn-hapus">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>

                <!-- Add Modal -->
                <div id="modalTambah" class="modal">
                    <div class="modal-content">
                        <span class="close" onclick="closeModal('tambah')">&times;</span>
                        <h2>Form Tambah Data Anak</h2>
                        <form action="aksi_tambahpemanak.php" method="post">
                            <label for="nama_anak">Nama Anak</label>
                            <input type="text" maxlength="10" id="nama_anak" name="nama_anak" required>

                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" required>

                            <label for="berat_badan">Berat badan</label>
                            <input type="text" id="berat_badan" name="berat_badan" required>

                            <label for="ket_bb">Ket Berat Badan</label>
                            <input type="text" id="ket_bb" name="ket_bb" required>

                            <label for="tinggi_badan">Tinggi Badan</label>
                            <input type="text" id="tinggi_badan" name="tinggi_badan" required>

                            <label for="ket_tb">Ket Tinggi Badan</label>
                            <input type="text" id="ket_tb" name="ket_tb" required>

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
                        <form action="aksi_editpemanak.php" method="post">
                            <input type="hidden" id="edit_id_anak" name="id_anak">
                            <div class="form-group">
                                <label for="edit_nama_anak">Nama Anak</label>
                                <input type="text" id="edit_nama_anak" name="nama_anak" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_tanggal">Tanggal</label>
                                <input type="date" id="edit_tanggal" name="tanggal" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_berat_badan">Berat Badan</label>
                                <input type="text" id="edit_berat_badan" name="berat_badan" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_ket_bb">Ket BB (Kg)</label>
                                <input type="text" id="edit_ket_bb" name="ket_bb" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_tinggi_badan">Tinggi Badan</label>
                                <input type="text" id="edit_tinggi_badan" name="tinggi_badan" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_ket_tb">Ket TB (Cm)</label>
                                <input type="text" id="edit_ket_tb" name="ket_tb" required>
                            </div>
                            <div class="buttons">
                                <button type="button" class="btn-close" onclick="closeModal('edit')">Tutup</button>
                                <button type="submit" class="btn-update">Tambah</button>
                            </div>
                        </form>
                    </div>
                </div>

                <footer>
                    <p>2023 © Posyandu | Create by <span class="author">Kelompok 3</span></p>
                </footer>
            </div>
        </div>

        <script>
            function openModal(type, nama_anak, tanggal, berat_badan, ket_bb, tinggi_badan, ket_tb) {
                if (type === 'tambah') {
                    document.getElementById("modalTambah").style.display = "flex"; // Show add modal
                } else if (type === 'edit') {
                    document.getElementById("modalEdit").style.display = "flex"; // Show edit modal
                    // Fill edit modal form with data
                    document.getElementById("edit_nama_anak").value = nama_anak;
                    document.getElementById("edit_tanggal").value = tanggal;
                    document.getElementById("edit_berat_badan").value = berat_badan;
                    document.getElementById("edit_ket_bb").value = ket_bb;
                    document.getElementById("edit_tinggi_badan").value = tinggi_badan;
                    document.getElementById("edit_ket_tb").value = ket_tb;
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
    </div>
</body>

</html>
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
                    <a href="Dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a>
                </li>
                <li>
                    <a href="Jadwal.php"><i class="fas fa-calendar-alt"></i> Jadwal</a>
                </li>
                <li>
                    <a href="petugas.php"><i class="fas fa-user-nurse"></i> Petugas</a>
                </li>
                <li>
                    <a href="Artikel.php"><i class="fas fa-file-alt"></i> Artikel</a>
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
                <a href="Dashboard.php">Dashboard</a> / <span>Data Orang Tua</span>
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
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
include 'connect.php';
$query = mysqli_query($conn, "SELECT * FROM dashboard");
while ($row = mysqli_fetch_array($query)) {
    ?>
<tr>
    <td><?= $row['username']; ?></td>
    <td><span class="encrypted"><?= $row['nik']; ?></span> <button onclick="decryptData(this)">Dekrip</button></td>
    <td><span class="encrypted"><?= $row['nama_ibu']; ?></span> <button onclick="decryptData(this)">Dekrip</button></td>
    <td><span class="encrypted"><?= $row['no_hp']; ?></span> <button onclick="decryptData(this)">Dekrip</button></td>
    <td><?= $row['nama_anak']; ?></td>
    <td><span class="encrypted"><?= $row['tempat_tgl_lahir']; ?></span> <button onclick="decryptData(this)">Dekrip</button></td>
    <td><span class="encrypted"><?= $row['alamat']; ?></span> <button onclick="decryptData(this)">Dekrip</button></td>
    <td>
        <!-- Tombol edit dll tetap -->
    </td>
</tr>
<?php } ?>

</tbody>

                </table>
                <div class="footer">Showing 1 to 2 of 2 entries</div>
            </div>
            <footer>
                <p>2024 &copy; posyandu | Created by Kelompok 3</p>
            </footer>
        </div>
    </div>

    <!-- Modal for Editing Data Orang Tua -->
    <div id="ModalEdit" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Form Edit Data Orang Tua</h2>
            <form action="aksi_editdash.php" method="POST">
                <div class="form-group">
                    <label for="edit_username">Username</label>
                    <input type="text" id="edit_username" name="username" required />
                </div>
                <div class="form-group">
                    <label for="edit_nik">Nik Ibu</label>
                    <input type="text" id="edit_nik" name="nik" required />
                </div>
                <div class="form-group">
                    <label for="edit_nama_ibu">Nama Ibu</label>
                    <input type="text" id="edit_nama_ibu" name="nama_ibu" required />
                </div>
                <div class="form-group">
                    <label for="edit_no_hp">No Handphone</label>
                    <input type="text" id="edit_no_hp" name="no_hp" required />
                </div>
                <div class="form-group">
                    <label for="edit_nama_anak">Nama Anak</label>
                    <input type="text" id="edit_nama_anak" name="nama_anak" required />
                </div>
                <div class="form-group">
                    <label for="edit_tempat_tgl_lahir">Tempat, Tanggal Lahir</label>
                    <input type="text" id="edit_tempat_tgl_lahir" name="tempat_tgl_lahir" required />
                </div>
                <div class="form-group">
                    <label for="edit_alamat">Alamat</label>
                    <input type="text" id="edit_alamat" name="alamat" required />
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-close" onclick="closeModal()">Tutup</button>
                    <button type="submit" class="btn-update">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fungsi untuk membuka modal edit
        function openModal(type, id_pengguna, username, nik, nama_ibu, no_hp, nama_anak, tempat_tgl_lahir, alamat) {
            if (type === 'edit') {
                document.getElementById("ModalEdit").style.display = "flex"; // Menampilkan modal edit
                // Mengisi data ke dalam form modal edit
                document.getElementById("edit_username").value = username;
                document.getElementById("edit_nik").value = nik;
                document.getElementById("edit_nama_ibu").value = nama_ibu;
                document.getElementById("edit_no_hp").value = no_hp;
                document.getElementById("edit_nama_anak").value = nama_anak;
                document.getElementById("edit_tempat_tgl_lahir").value = tempat_tgl_lahir;
                document.getElementById("edit_alamat").value = alamat;
            }
        }

        // Fungsi untuk menutup modal edit
        function closeModal() {
            document.getElementById("ModalEdit").style.display = "none"; // Menyembunyikan modal edit
        }

        // Menutup modal jika user mengklik di luar konten modal
        window.addEventListener("click", function (event) {
            const modalEdit = document.getElementById("ModalEdit");
            if (modalEdit && event.target === modalEdit) {
                modalEdit.style.display = "none";
            }
        });
function decryptData(button) {
    const span = button.previousElementSibling;
    const encryptedValue = span.textContent;

    fetch('decrypt.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'data=' + encodeURIComponent(encryptedValue)
    })
    .then(res => res.text())
    .then(decrypted => {
        span.textContent = decrypted;
        button.remove(); // Hapus tombol setelah didekripsi
    })
    .catch(() => {
        alert("Gagal mendekripsi data.");
    });
}

    </script>

</body>

</html>
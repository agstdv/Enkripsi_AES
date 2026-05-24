<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Posyandu - Imunisasi</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="imunisasi.css" />
</head>

<body>
  <div class="container">
    <!-- Sidebar Menu -->
    <nav class="sidebar">
      <div class="logo">
        <img
          src="https://1.bp.blogspot.com/-7q_IogOnUHo/YNHgD0ioCSI/AAAAAAAAInM/MXO6tYZM5J0PGzV7a9Wa6oJMaRRuxHD6gCLcBGAsYHQ/s16000/logo-posyandu.png"
          alt="Posyandu Logo" />
      </div>
      <ul class="menu">
        <li><a href="Dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
        <li> <a href="Jadwal.php"><i class="fas fa-calendar-alt"></i> Jadwal</a></li>
        <li> <a href="petugas.php"><i class="fas fa-user-nurse"></i> Petugas</a></li>
        <li> <a href="Artikel.php"><i class="fas fa-file-alt"></i> Artikel</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
      </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
      <h1>Imunisasi</h1>
      <h2>Berikut adalah informasi data Imunisasi Anak</h2>
      <div class="breadcrumb">
        <a href="Dashboard.php">Dashboard</a> / <span>Imunisasi</span>
      </div>
      <button class="upload-button" onclick="openModal('tambah')">+Tambah Data</button>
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
        <table>
          <thead>
            <tr>
              <th>Nama Anak</th>
              <th>Tgl Imunisasi</th>
              <th>Imunisasi</th>
              <th>Vitamin</th>
              <th>Opsi</th>
            </tr>
          </thead>
          <tbody>

            <?php
            // Koneksi database
            include 'connect.php';
            $query = mysqli_query($conn, "SELECT * FROM imunisasi");
            while ($row = mysqli_fetch_array($query)) {
              ?>
              <tr>
                <td><?= $row['nama_anak']; ?></td>
                <td><?= $row['tgl_imunisasi']; ?></td>
                <td><?= $row['imunisasi']; ?></td>
                <td><?= $row['vitamin']; ?></td>
                <td>
                  <button class='btn-edit'
                    onclick="openModal('edit', '<?= $row['nama_anak']; ?>', '<?= $row['tgl_imunisasi']; ?>', '<?= $row['imunisasi']; ?>', '<?= $row['vitamin']; ?>')">Edit</button>
                  <form action="aksi_hapusimun.php" method="GET" style="display:inline;"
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
        <div class="footer">Showing 1 of 2 entries</div>
      </div>
      <!-- Modal Form Jadwal -->
      <div id="modalTambah" class="modal">
        <div class="modal-content">
          <span class="close-button" onclick="closeModal('tambah')">&times;</span>
          <h3>Form Tambah Imunisasi Posyandu</h3>
          <form action="aksi_tambahimun.php" method="post">
            <div class="form-group">
              <label for="nama_anak">Nama Anak</label>
              <input type="text" id="nama_anak" name="nama_anak" required>
            </div>
            <div class="form-group">
              <label for="tgl_imunisasi">Tanggal Imunisasi:</label>
              <input type="date" id="tgl_imunisasi" name="tgl_imunisasi" required>
            </div>
            <div class="form-group">
              <label for="imunisasi">Imunisasi:</label>
              <input type="text" id="imunisasi" name="imunisasi" required>
            </div>
            <div class="form-group">
              <label for="vitamin">Vitamin:</label>
              <input type="text" id="vitamin" name="vitamin" required>
            </div>
            <div class="buttons">
              <button type="button" class="close-btn" onclick="closeModal('tambah')">Tutup</button>
              <button type="submit" class="save-btn">Simpan</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Modal Edit -->
      <div id="modalEdit" class="modal">
        <div class="modal-content">
          <span class="close-button" onclick="closeModal('edit')">&times;</span>
          <h3>Form Edit Imunisasi Posyandu</h3>
          <form action="aksi_editimun.php" method="post">
            <input type="hidden" id="edit_id_imunisasi" name="id_imunisasi">
            <div class="form-group">
              <label for="edit_nama_anak">Nama Anak:</label>
              <input type="text" id="edit_nama_anak" name="nama_anak" required>
            </div>
            <div class="form-group">
              <label for="tgl_imunisasi">Tanggal Imunisasi:</label>
              <input type="date" id="edit_tgl_imunisasi" name="tgl_imunisasi" required>
            </div>
            <div class="form-group">
              <label for="edit_imunisasi">Imunisasi:</label>
              <input type="text" id="edit_imunisasi" name="imunisasi" required>
            </div>
            <div class="form-group">
              <label for="edit_vitamin">Vitamin:</label>
              <input type="text" id="edit_vitamin" name="vitamin" required>
            </div>
            <div class="buttons">
              <button type="button" class="close-btn" onclick="closeModal('edit')">Tutup</button>
              <button type="submit" class="save-btn">Simpan</button>
            </div>
          </form>
        </div>
      </div>

      <script>
        // Fungsi untuk membuka modal
        function openModal(type, nama_anak, tgl_imunisasi, imunisasi, vitamin) {
          if (type === 'tambah') {
            document.getElementById("modalTambah").style.display = "flex"; // Menampilkan modal tambah
          } else if (type === 'edit') {
            document.getElementById("modalEdit").style.display = "flex"; // Menampilkan modal edit
            // Mengisi data ke dalam form modal edit

            document.getElementById("edit_nama_anak").value = nama_anak;
            document.getElementById("edit_tgl_imunisasi").value = tgl_imunisasi;
            document.getElementById("edit_imunisasi").value = imunisasi;
            document.getElementById("edit_vitamin").value = vitamin;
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
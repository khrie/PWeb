<?php

include("config.php");
include("auth.php");
include("upload_helper.php");
require_login();

if (!isset($_GET['id'])) {
    header('Location: list-siswa.php');
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM pendaftar_ppdb WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

if (!$query || mysqli_num_rows($query) < 1) {
    die("Data pendaftar tidak ditemukan...");
}

$fotoPreview = foto_tampil($siswa['foto'], $siswa['jenis_kelamin']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pendaftar PPDB - SMAN Banua Kalsel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="main-header">
        <div class="navbar">
            <div class="logo-area">
                <img src="assets/banua.png" alt="Logo SMAN Banua Kalsel">
                <span class="school-name">SMAN Banua Kalsel</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="form-daftar.php">Daftar PPDB</a></li>
                    <li><a href="list-siswa.php" class="active">Data Pendaftar</a></li>
                    <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                </ul>
            </nav>
        </div>
        <div class="hero-banner">
            <h1>Edit Data Pendaftar PPDB</h1>
            <p>Perbarui biodata, foto, atau status seleksi calon siswa</p>
        </div>
    </header>

    <main>
        <section>
            <h2>Formulir Edit Data</h2>
            <form action="proses-edit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>">

                <div class="form-group">
                    <label for="nisn">NISN:</label>
                    <input type="text" id="nisn" name="nisn" value="<?php echo htmlspecialchars($siswa['nisn']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap:</label>
                    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required>
                </div>

                <div class="form-group radio-group">
                    <label>Jenis Kelamin:</label>
                    <?php $jk = $siswa['jenis_kelamin']; ?>
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?php echo ($jk == 'Laki-laki') ? "checked" : ""; ?> required> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?php echo ($jk == 'Perempuan') ? "checked" : ""; ?> required> Perempuan</label>
                </div>

                <div class="form-group">
                    <label for="sekolah_asal">Asal Sekolah (SMP/MTs):</label>
                    <input type="text" id="sekolah_asal" name="sekolah_asal" value="<?php echo htmlspecialchars($siswa['sekolah_asal']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="jurusan">Pilihan Jurusan:</label>
                    <?php $jurusan = $siswa['jurusan']; ?>
                    <select id="jurusan" name="jurusan" required>
                        <option value="IPA" <?php echo ($jurusan == 'IPA') ? "selected" : ""; ?>>IPA (Ilmu Pengetahuan Alam)</option>
                        <option value="IPS" <?php echo ($jurusan == 'IPS') ? "selected" : ""; ?>>IPS (Ilmu Pengetahuan Sosial)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nilai_rata">Nilai Rata-rata Rapor:</label>
                    <input type="number" id="nilai_rata" name="nilai_rata" min="0" max="100" step="0.01" value="<?php echo htmlspecialchars($siswa['nilai_rata']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap:</label>
                    <textarea id="alamat" name="alamat" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="foto">Ganti Pas Foto (Opsional):</label>
                    <img src="<?php echo htmlspecialchars($fotoPreview); ?>" alt="Foto saat ini" class="foto-preview">
                    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <span class="hint">Kosongkan jika tidak ingin mengganti foto. Format JPG/PNG/WEBP, maks. 2 MB.</span>
                </div>

                <div class="form-group">
                    <label for="status_seleksi">Status Seleksi:</label>
                    <?php $status = $siswa['status_seleksi']; ?>
                    <select id="status_seleksi" name="status_seleksi" required>
                        <option value="Menunggu" <?php echo ($status == 'Menunggu') ? "selected" : ""; ?>>Menunggu</option>
                        <option value="Diterima" <?php echo ($status == 'Diterima') ? "selected" : ""; ?>>Diterima</option>
                        <option value="Tidak Diterima" <?php echo ($status == 'Tidak Diterima') ? "selected" : ""; ?>>Tidak Diterima</option>
                    </select>
                </div>

                <button type="submit" name="simpan" class="btn">Simpan Perubahan</button>
                <a href="list-siswa.php" class="btn btn-secondary">Batal</a>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SMAN Banua Kalsel. All rights reserved.</p>
    </footer>
</body>
</html>

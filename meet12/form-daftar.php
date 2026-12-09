<?php include("auth.php"); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir PPDB - SMAN Banua Kalsel</title>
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
                    <li><a href="form-daftar.php" class="active">Daftar PPDB</a></li>
                    <li><a href="list-siswa.php">Data Pendaftar</a></li>
                    <?php if (is_logged_in()): ?>
                        <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <div class="hero-banner">
            <h1>Formulir Pendaftaran PPDB</h1>
            <p>Lengkapi data dan unggah foto calon peserta didik baru</p>
        </div>
    </header>

    <main>
        <section>
            <h2>Isi Biodata Calon Siswa</h2>
            <form action="proses-pendaftaran.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nisn">NISN:</label>
                    <input type="text" id="nisn" name="nisn" placeholder="Contoh: 0091234567" required>
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap:</label>
                    <input type="text" id="nama" name="nama" placeholder="Nama sesuai ijazah/rapor" required>
                </div>

                <div class="form-group radio-group">
                    <label>Jenis Kelamin:</label>
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan</label>
                </div>

                <div class="form-group">
                    <label for="sekolah_asal">Asal Sekolah (SMP/MTs):</label>
                    <input type="text" id="sekolah_asal" name="sekolah_asal" placeholder="Contoh: SMPN 1 Banjarbaru" required>
                </div>

                <div class="form-group">
                    <label for="jurusan">Pilihan Jurusan:</label>
                    <select id="jurusan" name="jurusan" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="IPA">IPA (Ilmu Pengetahuan Alam)</option>
                        <option value="IPS">IPS (Ilmu Pengetahuan Sosial)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nilai_rata">Nilai Rata-rata Rapor:</label>
                    <input type="number" id="nilai_rata" name="nilai_rata" min="0" max="100" step="0.01" placeholder="Contoh: 86.50" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap:</label>
                    <textarea id="alamat" name="alamat" placeholder="Alamat tempat tinggal sekarang" required></textarea>
                </div>

                <div class="form-group">
                    <label for="foto">Pas Foto (Wajib):</label>
                    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                    <span class="hint">Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.</span>
                </div>

                <button type="submit" name="daftar" class="btn">Daftar Sekarang</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SMAN Banua Kalsel. All rights reserved.</p>
    </footer>
</body>
</html>

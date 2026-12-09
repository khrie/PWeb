<?php

include("config.php");
include("auth.php");

$jumlah_ipa = 0;
$jumlah_ips = 0;
$q_rekap = mysqli_query($db, "SELECT jurusan, COUNT(*) AS total FROM pendaftar_ppdb GROUP BY jurusan");
if ($q_rekap) {
    while ($row = mysqli_fetch_assoc($q_rekap)) {
        if ($row['jurusan'] == 'IPA') {
            $jumlah_ipa = (int) $row['total'];
        } elseif ($row['jurusan'] == 'IPS') {
            $jumlah_ips = (int) $row['total'];
        }
    }
}
$total_pendaftar = $jumlah_ipa + $jumlah_ips;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB - SMAN Banua Kalsel</title>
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
                    <li><a href="index.php" class="active">Beranda</a></li>
                    <li><a href="form-daftar.php">Daftar PPDB</a></li>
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
            <h1>Penerimaan Peserta Didik Baru</h1>
            <p>Bilingual Boarding School &amp; Program Garuda Transformasi</p>
        </div>
    </header>

    <main>
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'sukses'): ?>
                <p class="status-msg status-sukses">Pendaftaran PPDB beserta foto berhasil disimpan!</p>
            <?php elseif ($_GET['status'] == 'logout'): ?>
                <p class="status-msg status-sukses">Anda berhasil logout dari sistem panitia.</p>
            <?php elseif ($_GET['status'] == 'duplikat'): ?>
                <p class="status-msg status-gagal">Pendaftaran gagal! NISN tersebut sudah terdaftar sebelumnya.</p>
            <?php elseif ($_GET['status'] == 'foto_wajib'): ?>
                <p class="status-msg status-gagal">Pendaftaran gagal! Pas foto wajib diunggah.</p>
            <?php elseif ($_GET['status'] == 'foto_format'): ?>
                <p class="status-msg status-gagal">Pendaftaran gagal! Format foto harus JPG, PNG, atau WEBP yang valid.</p>
            <?php elseif ($_GET['status'] == 'foto_besar'): ?>
                <p class="status-msg status-gagal">Pendaftaran gagal! Ukuran foto maksimal 2 MB.</p>
            <?php else: ?>
                <p class="status-msg status-gagal">Pendaftaran gagal! Pastikan seluruh data dan foto diisi dengan benar.</p>
            <?php endif; ?>
        <?php endif; ?>

        <section>
            <h2>Informasi PPDB</h2>
            <p>Pendaftaran peserta didik baru SMAN Banua Kalimantan Selatan tahun ajaran baru telah dibuka. Calon siswa wajib melengkapi biodata dan mengunggah pas foto terbaru melalui formulir pendaftaran.</p>

            <h3>Persyaratan Umum</h3>
            <ul>
                <li>Lulusan SMP/MTs sederajat.</li>
                <li>Memiliki nilai rata-rata rapor minimal 80.</li>
                <li>Mengunggah pas foto resmi terbaru (JPG, PNG, atau WEBP, maksimal 2 MB).</li>
                <li>Memilih jurusan peminatan (IPA atau IPS) dan mengikuti seleksi wawancara.</li>
            </ul>
        </section>

        <section>
            <h2>Jurusan &amp; Statistik Pendaftar</h2>
            <p>Total pendaftar tercatat saat ini: <strong><?php echo $total_pendaftar; ?></strong> calon siswa.</p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jurusan</th>
                            <th>Kuota</th>
                            <th>Pendaftar Masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>IPA (Ilmu Pengetahuan Alam)</td>
                            <td>40</td>
                            <td><?php echo $jumlah_ipa; ?></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>IPS (Ilmu Pengetahuan Sosial)</td>
                            <td>40</td>
                            <td><?php echo $jumlah_ips; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 24px; text-align: center;">
                <a href="form-daftar.php" class="btn">Daftar Sekarang</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SMAN Banua Kalsel. All rights reserved.</p>
    </footer>
</body>
</html>

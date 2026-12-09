<?php

include("koneksi.php");
cek_level("pegawai");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pegawai</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="kotak_dashboard">
        <h1>Halaman Pegawai</h1>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == "akses_ditolak"): ?>
            <div class="alert alert-gagal">Akses ditolak! Anda hanya berhak mengakses halaman Pegawai.</div>
        <?php endif; ?>

        <p class="salam">
            Halo <strong><?php echo htmlspecialchars($_SESSION['nama']); ?></strong> (<code><?php echo htmlspecialchars($_SESSION['username']); ?></code>), Anda telah login sebagai <span class="badge badge-pegawai"><?php echo htmlspecialchars($_SESSION['level']); ?></span>.
        </p>

        <div class="panel_info">
            <h3>Hak Akses Pegawai</h3>
            <ul>
                <li>Mengakses menu operasional harian pegawai.</li>
                <li>Mencatat dan memproses data layanan atau transaksi kerja.</li>
                <li>Melihat jadwal dan tugas kepegawaian.</li>
            </ul>
        </div>

        <a href="logout.php" class="tombol_logout">LOGOUT</a>
    </div>
</body>
</html>

<?php

include("koneksi.php");
cek_level("pengurus");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pengurus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="kotak_dashboard">
        <h1>Halaman Pengurus</h1>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == "akses_ditolak"): ?>
            <div class="alert alert-gagal">Akses ditolak! Anda hanya berhak mengakses halaman Pengurus.</div>
        <?php endif; ?>

        <p class="salam">
            Halo <strong><?php echo htmlspecialchars($_SESSION['nama']); ?></strong> (<code><?php echo htmlspecialchars($_SESSION['username']); ?></code>), Anda telah login sebagai <span class="badge badge-pengurus"><?php echo htmlspecialchars($_SESSION['level']); ?></span>.
        </p>

        <div class="panel_info">
            <h3>Hak Akses Pengurus</h3>
            <ul>
                <li>Memantau laporan kegiatan dan perkembangan organisasi.</li>
                <li>Meninjau rekap administrasi dan agenda kepengurusan.</li>
                <li>Melakukan verifikasi data sesuai wewenang pengurus.</li>
            </ul>
        </div>

        <a href="logout.php" class="tombol_logout">LOGOUT</a>
    </div>
</body>
</html>

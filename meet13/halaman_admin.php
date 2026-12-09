<?php

include("koneksi.php");
cek_level("admin");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="kotak_dashboard">
        <h1>Halaman Admin</h1>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == "akses_ditolak"): ?>
            <div class="alert alert-gagal">Akses ditolak! Halaman tersebut bukan hak akses Admin.</div>
        <?php endif; ?>

        <p class="salam">
            Halo <strong><?php echo htmlspecialchars($_SESSION['nama']); ?></strong> (<code><?php echo htmlspecialchars($_SESSION['username']); ?></code>), Anda telah login sebagai <span class="badge badge-admin"><?php echo htmlspecialchars($_SESSION['level']); ?></span>.
        </p>

        <div class="panel_info">
            <h3>Hak Akses Admin</h3>
            <ul>
                <li>Mengelola data user dan pembagian level hak akses.</li>
                <li>Mengontrol seluruh data dan konfigurasi sistem.</li>
                <li>Memantau aktivitas pegawai dan pengurus.</li>
            </ul>
        </div>

        <a href="logout.php" class="tombol_logout">LOGOUT</a>
    </div>
</body>
</html>

<?php

include("koneksi.php");
session_start();

if (isset($_SESSION['level']) && in_array($_SESSION['level'], ['admin', 'pegawai', 'pengurus'], true)) {
    redirect_sesuai_level($_SESSION['level']);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Multi User Level - PHP &amp; MySQLi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Login Multi User Level<br>PHP dan MySQLi</h1>

    <?php
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "gagal") {
            echo "<div class='alert alert-gagal'>Username dan Password tidak sesuai!</div>";
        } elseif ($_GET['pesan'] == "belum_login") {
            echo "<div class='alert alert-gagal'>Silakan login terlebih dahulu!</div>";
        } elseif ($_GET['pesan'] == "logout") {
            echo "<div class='alert alert-sukses'>Anda berhasil logout.</div>";
        }
    }
    ?>

    <div class="kotak_login">
        <p class="tulisan_login">Silahkan login</p>

        <form action="cek_login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form_login" placeholder="Username .." required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form_login" placeholder="Password .." required>

            <input type="submit" class="tombol_login" value="LOGIN">
        </form>

        <div class="info_demo">
            <strong>Akun Demo:</strong><br>
            Admin: <code>admin</code> / <code>admin123</code><br>
            Pegawai: <code>pegawai</code> / <code>pegawai123</code><br>
            Pengurus: <code>pengurus</code> / <code>pengurus123</code>
        </div>
    </div>
</body>
</html>

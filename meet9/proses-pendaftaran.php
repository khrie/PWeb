<?php

include("config.php");

if (isset($_POST['daftar'])) {
    $nama = mysqli_real_escape_string($db, trim($_POST['nama'] ?? ''));
    $alamat = mysqli_real_escape_string($db, trim($_POST['alamat'] ?? ''));
    $jk = mysqli_real_escape_string($db, trim($_POST['jenis_kelamin'] ?? ''));
    $agama = mysqli_real_escape_string($db, trim($_POST['agama'] ?? ''));
    $sekolah = mysqli_real_escape_string($db, trim($_POST['sekolah_asal'] ?? ''));

    if ($nama === '' || $alamat === '' || $jk === '' || $agama === '' || $sekolah === '') {
        header('Location: index.php?status=gagal');
        exit;
    }

    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES ('$nama', '$alamat', '$jk', '$agama', '$sekolah')";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: index.php?status=sukses');
        exit;
    } else {
        header('Location: index.php?status=gagal');
        exit;
    }
} else {
    die("Akses dilarang...");
}

?>

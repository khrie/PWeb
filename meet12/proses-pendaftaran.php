<?php

include("config.php");
include("upload_helper.php");

if (isset($_POST['daftar'])) {
    $nisn = mysqli_real_escape_string($db, trim($_POST['nisn'] ?? ''));
    $nama = mysqli_real_escape_string($db, trim($_POST['nama'] ?? ''));
    $jk = mysqli_real_escape_string($db, trim($_POST['jenis_kelamin'] ?? ''));
    $sekolah = mysqli_real_escape_string($db, trim($_POST['sekolah_asal'] ?? ''));
    $jurusan = mysqli_real_escape_string($db, trim($_POST['jurusan'] ?? ''));
    $nilai = (float) ($_POST['nilai_rata'] ?? -1);
    $alamat = mysqli_real_escape_string($db, trim($_POST['alamat'] ?? ''));

    if ($nisn === '' || $nama === '' || ($jk !== 'Laki-laki' && $jk !== 'Perempuan') || $sekolah === '' || ($jurusan !== 'IPA' && $jurusan !== 'IPS') || $nilai < 0 || $nilai > 100 || $alamat === '') {
        header('Location: index.php?status=gagal');
        exit;
    }

    $cek = mysqli_query($db, "SELECT id FROM pendaftar_ppdb WHERE nisn='$nisn' LIMIT 1");
    if ($cek && mysqli_num_rows($cek) > 0) {
        header('Location: index.php?status=duplikat');
        exit;
    }

    $upload = upload_foto('foto', $nisn);
    if (!$upload['ok']) {
        header('Location: index.php?status=' . $upload['error']);
        exit;
    }

    $foto_esc = mysqli_real_escape_string($db, $upload['path']);
    $sql = "INSERT INTO pendaftar_ppdb (nisn, nama, jenis_kelamin, sekolah_asal, jurusan, nilai_rata, alamat, foto, status_seleksi) VALUES ('$nisn', '$nama', '$jk', '$sekolah', '$jurusan', $nilai, '$alamat', '$foto_esc', 'Menunggu')";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: index.php?status=sukses');
        exit;
    } else {
        hapus_foto_upload($upload['path']);
        header('Location: index.php?status=gagal');
        exit;
    }
} else {
    die("Akses dilarang...");
}

?>

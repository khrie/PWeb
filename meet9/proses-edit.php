<?php

include("config.php");

if (isset($_POST['simpan'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $nama = mysqli_real_escape_string($db, trim($_POST['nama'] ?? ''));
    $alamat = mysqli_real_escape_string($db, trim($_POST['alamat'] ?? ''));
    $jk = mysqli_real_escape_string($db, trim($_POST['jenis_kelamin'] ?? ''));
    $agama = mysqli_real_escape_string($db, trim($_POST['agama'] ?? ''));
    $sekolah = mysqli_real_escape_string($db, trim($_POST['sekolah_asal'] ?? ''));

    if ($id <= 0 || $nama === '' || $alamat === '' || $jk === '' || $agama === '' || $sekolah === '') {
        die("Gagal menyimpan perubahan...");
    }

    $sql = "UPDATE calon_siswa SET nama='$nama', alamat='$alamat', jenis_kelamin='$jk', agama='$agama', sekolah_asal='$sekolah' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: list-siswa.php');
        exit;
    } else {
        die("Gagal menyimpan perubahan...");
    }
} else {
    die("Akses dilarang...");
}

?>

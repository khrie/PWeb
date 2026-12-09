<?php

include("config.php");
include("auth.php");
include("upload_helper.php");
require_login();

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $q_foto = mysqli_query($db, "SELECT foto FROM pendaftar_ppdb WHERE id=$id LIMIT 1");
    $row = $q_foto ? mysqli_fetch_assoc($q_foto) : null;

    $sql = "DELETE FROM pendaftar_ppdb WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if ($query) {
        if ($row) {
            hapus_foto_upload($row['foto']);
        }
        header('Location: list-siswa.php');
        exit;
    } else {
        die("Gagal menghapus data...");
    }
} else {
    die("Akses dilarang...");
}

?>

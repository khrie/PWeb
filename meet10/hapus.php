<?php

include("config.php");

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $sql = "DELETE FROM pendaftar_ppdb WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: list-siswa.php');
        exit;
    } else {
        die("Gagal menghapus data...");
    }
} else {
    die("Akses dilarang...");
}

?>

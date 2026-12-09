<?php

mysqli_report(MYSQLI_REPORT_OFF);

$host = $_SERVER['HTTP_HOST'] ?? '';
$is_local = ($host === '' || strpos($host, 'localhost') === 0 || strpos($host, '127.0.0.1') === 0);

if (!$is_local && file_exists(__DIR__ . '/config.hosting.php')) {
    include(__DIR__ . '/config.hosting.php');
} else {
    $server = "localhost";
    $user = "root";
    $password = "";
    $nama_database = "multi_user";
}

$koneksi = mysqli_connect($server, $user, $password, $nama_database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function redirect_sesuai_level($level)
{
    if ($level === 'admin') {
        header("location:halaman_admin.php");
        exit;
    } elseif ($level === 'pegawai') {
        header("location:halaman_pegawai.php");
        exit;
    } elseif ($level === 'pengurus') {
        header("location:halaman_pengurus.php");
        exit;
    }
    header("location:index.php?pesan=gagal");
    exit;
}

function cek_level($level_wajib)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['level']) || $_SESSION['level'] === '') {
        header("location:index.php?pesan=belum_login");
        exit;
    }
    if ($_SESSION['level'] !== $level_wajib) {
        if (in_array($_SESSION['level'], ['admin', 'pegawai', 'pengurus'], true)) {
            header("location:halaman_" . $_SESSION['level'] . ".php?pesan=akses_ditolak");
            exit;
        }
        header("location:index.php?pesan=gagal");
        exit;
    }
}

?>

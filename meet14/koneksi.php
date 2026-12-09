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
    $nama_database = "tutorial";
}

$connect = mysqli_connect($server, $user, $password, $nama_database);

if (!$connect) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>

<?php

session_start();
include("koneksi.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location:index.php");
    exit;
}

$username = mysqli_real_escape_string($koneksi, trim($_POST['username'] ?? ''));
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header("location:index.php?pesan=gagal");
    exit;
}

$login = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' LIMIT 1");
$data = $login ? mysqli_fetch_assoc($login) : null;

if ($data && password_verify($password, $data['password'])) {
    session_regenerate_id(true);
    $_SESSION['id'] = (int) $data['id'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['level'] = $data['level'];

    redirect_sesuai_level($data['level']);
} else {
    header("location:index.php?pesan=gagal");
    exit;
}

?>

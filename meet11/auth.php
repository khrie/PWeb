<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function require_login()
{
    if (!isset($_SESSION['id_user'])) {
        header('Location: login.php');
        exit;
    }
}

function require_admin()
{
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        set_flash('danger', 'Akses ditolak! Halaman tersebut khusus untuk Admin.');
        header('Location: index.php');
        exit;
    }
}

function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

?>

<?php

function upload_foto($field_name, $prefix)
{
    if (!isset($_FILES[$field_name]) || $_FILES[$field_name]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'error' => 'foto_wajib'];
    }

    $file = $_FILES[$field_name];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'foto_gagal'];
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'foto_besar'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed, true) || @getimagesize($file['tmp_name']) === false) {
        return ['ok' => false, 'error' => 'foto_format'];
    }

    $upload_dir = __DIR__ . '/uploads';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $safe_prefix = preg_replace('/[^a-zA-Z0-9_-]/', '', $prefix);
    $filename = ($safe_prefix !== '' ? $safe_prefix : 'siswa') . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    $rel_path = 'uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $rel_path)) {
        return ['ok' => false, 'error' => 'foto_gagal'];
    }

    return ['ok' => true, 'path' => $rel_path];
}

function hapus_foto_upload($path)
{
    if (strpos($path, 'uploads/') === 0) {
        $full_path = __DIR__ . '/' . $path;
        if (is_file($full_path)) {
            unlink($full_path);
        }
    }
}

function foto_tampil($path, $jenis_kelamin)
{
    if ($path !== '' && is_file(__DIR__ . '/' . $path)) {
        return $path;
    }
    return ($jenis_kelamin === 'Perempuan') ? 'assets/default-perempuan.png' : 'assets/default-laki.png';
}

?>

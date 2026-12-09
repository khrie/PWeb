<?php

include("config.php");
include("auth.php");
include("upload_helper.php");
require_login();

if (isset($_POST['simpan'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $nisn = mysqli_real_escape_string($db, trim($_POST['nisn'] ?? ''));
    $nama = mysqli_real_escape_string($db, trim($_POST['nama'] ?? ''));
    $jk = mysqli_real_escape_string($db, trim($_POST['jenis_kelamin'] ?? ''));
    $sekolah = mysqli_real_escape_string($db, trim($_POST['sekolah_asal'] ?? ''));
    $jurusan = mysqli_real_escape_string($db, trim($_POST['jurusan'] ?? ''));
    $nilai = (float) ($_POST['nilai_rata'] ?? -1);
    $alamat = mysqli_real_escape_string($db, trim($_POST['alamat'] ?? ''));
    $status = mysqli_real_escape_string($db, trim($_POST['status_seleksi'] ?? ''));

    $valid_status = ($status === 'Menunggu' || $status === 'Diterima' || $status === 'Tidak Diterima');

    if ($id <= 0 || $nisn === '' || $nama === '' || ($jk !== 'Laki-laki' && $jk !== 'Perempuan') || $sekolah === '' || ($jurusan !== 'IPA' && $jurusan !== 'IPS') || $nilai < 0 || $nilai > 100 || $alamat === '' || !$valid_status) {
        die("Gagal menyimpan perubahan: data tidak valid.");
    }

    $q_lama = mysqli_query($db, "SELECT foto FROM pendaftar_ppdb WHERE id=$id LIMIT 1");
    $lama = $q_lama ? mysqli_fetch_assoc($q_lama) : null;
    if (!$lama) {
        die("Data pendaftar tidak ditemukan.");
    }

    $cek = mysqli_query($db, "SELECT id FROM pendaftar_ppdb WHERE nisn='$nisn' AND id!=$id LIMIT 1");
    if ($cek && mysqli_num_rows($cek) > 0) {
        die("Gagal menyimpan perubahan: NISN sudah digunakan oleh pendaftar lain.");
    }

    $foto_baru = $lama['foto'];
    $ada_upload_baru = isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;
    if ($ada_upload_baru) {
        $upload = upload_foto('foto', $nisn);
        if (!$upload['ok']) {
            die("Gagal mengunggah foto baru (" . htmlspecialchars($upload['error']) . ").");
        }
        $foto_baru = $upload['path'];
    }

    $foto_esc = mysqli_real_escape_string($db, $foto_baru);
    $sql = "UPDATE pendaftar_ppdb SET nisn='$nisn', nama='$nama', jenis_kelamin='$jk', sekolah_asal='$sekolah', jurusan='$jurusan', nilai_rata=$nilai, alamat='$alamat', foto='$foto_esc', status_seleksi='$status' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if ($query) {
        if ($ada_upload_baru && $lama['foto'] !== $foto_baru) {
            hapus_foto_upload($lama['foto']);
        }
        header('Location: list-siswa.php');
        exit;
    } else {
        if ($ada_upload_baru) {
            hapus_foto_upload($foto_baru);
        }
        die("Gagal menyimpan perubahan...");
    }
} else {
    die("Akses dilarang...");
}

?>

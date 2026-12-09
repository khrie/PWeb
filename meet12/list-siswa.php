<?php

include("config.php");
include("auth.php");
include("upload_helper.php");
require_login();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar PPDB - SMAN Banua Kalsel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="main-header">
        <div class="navbar">
            <div class="logo-area">
                <img src="assets/banua.png" alt="Logo SMAN Banua Kalsel">
                <span class="school-name">SMAN Banua Kalsel</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="form-daftar.php">Daftar PPDB</a></li>
                    <li><a href="list-siswa.php" class="active">Data Pendaftar</a></li>
                    <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                </ul>
            </nav>
        </div>
        <div class="hero-banner">
            <h1>Data Pendaftar PPDB</h1>
            <p>Daftar calon peserta didik baru SMAN Banua Kalsel</p>
        </div>
    </header>

    <main>
        <section>
            <h2>Daftar Calon Siswa</h2>
            <p style="margin-bottom: 14px;">
                <a href="form-daftar.php" class="btn">[+] Tambah Pendaftar</a>
            </p>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Asal Sekolah</th>
                            <th>Jurusan</th>
                            <th>Nilai</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM pendaftar_ppdb ORDER BY id ASC";
                        $query = mysqli_query($db, $sql);
                        $no = 1;

                        while ($siswa = mysqli_fetch_assoc($query)) {
                            $badgeClass = 'badge-menunggu';
                            if ($siswa['status_seleksi'] == 'Diterima') {
                                $badgeClass = 'badge-diterima';
                            } elseif ($siswa['status_seleksi'] == 'Tidak Diterima') {
                                $badgeClass = 'badge-ditolak';
                            }

                            $fotoSrc = foto_tampil($siswa['foto'], $siswa['jenis_kelamin']);

                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td><img src='" . htmlspecialchars($fotoSrc) . "' alt='Foto " . htmlspecialchars($siswa['nama']) . "' class='foto-thumb'></td>";
                            echo "<td>" . htmlspecialchars($siswa['nisn']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['nama']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['jenis_kelamin']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['sekolah_asal']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['jurusan']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['nilai_rata']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['alamat']) . "</td>";
                            echo "<td><span class='badge $badgeClass'>" . htmlspecialchars($siswa['status_seleksi']) . "</span></td>";
                            echo "<td>";
                            echo "<a class='action-link' href='form-edit.php?id=" . $siswa['id'] . "'>Edit</a> | ";
                            echo "<a class='action-link action-delete' href='hapus.php?id=" . $siswa['id'] . "' onclick=\"return confirm('Apakah yakin ingin menghapus data pendaftar ini?')\">Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <p>Total Pendaftar: <strong><?php echo mysqli_num_rows($query); ?></strong></p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SMAN Banua Kalsel. All rights reserved.</p>
    </footer>
</body>
</html>

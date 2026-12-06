<?php include("config.php"); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru | SMK Coding</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h3>Siswa yang sudah mendaftar</h3>
        </header>

        <nav>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="form-daftar.php">[+] Tambah Baru</a></li>
            </ul>
        </nav>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Jenis Kelamin</th>
                    <th>Agama</th>
                    <th>Sekolah Asal</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM calon_siswa";
                $query = mysqli_query($db, $sql);

                while ($siswa = mysqli_fetch_array($query)) {
                    echo "<tr>";

                    echo "<td>" . $siswa['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['alamat']) . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['jenis_kelamin']) . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['agama']) . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['sekolah_asal']) . "</td>";

                    echo "<td>";
                    echo "<a class='action-link' href='form-edit.php?id=" . $siswa['id'] . "'>Edit</a> | ";
                    echo "<a class='action-link action-delete' href='hapus.php?id=" . $siswa['id'] . "' onclick=\"return confirm('Apakah yakin akan menghapus?')\">Hapus</a>";
                    echo "</td>";

                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <p>Total: <?php echo mysqli_num_rows($query); ?></p>
    </div>
</body>
</html>

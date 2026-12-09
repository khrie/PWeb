<?php

include("koneksi.php");

$mahasiswa = mysqli_query($connect, "SELECT * FROM mahasiswa ORDER BY id ASC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa Kelas IX RPL - SMKN 2 Langsa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>SEKOLAH MENENGAH KEJURUAN NEGERI 2 LANGSA</h2>
            <p class="subtitle">Daftar Siswa Kelas IX Jurusan Rekayasa Perangkat Lunak</p>
        </header>

        <div class="toolbar">
            <a href="laporan_pdf.php" class="btn">Unduh Laporan PDF</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Tanggal Lahir</th>
                        <th>Nomor HP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($mahasiswa)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['nim']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_lengkap']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['tanggal_lahir']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <p class="total">Total Siswa: <strong><?php echo mysqli_num_rows($mahasiswa); ?></strong></p>
    </div>
</body>
</html>

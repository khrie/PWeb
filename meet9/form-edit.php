<?php

include("config.php");

if (!isset($_GET['id'])) {
    header('Location: list-siswa.php');
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

if (!$query || mysqli_num_rows($query) < 1) {
    die("data tidak ditemukan...");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Edit Siswa | SMK Coding</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h3>Formulir Edit Siswa</h3>
        </header>

        <nav>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="list-siswa.php">Pendaftar</a></li>
            </ul>
        </nav>

        <form action="proses-edit.php" method="POST">
            <fieldset>
                <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>">

                <p>
                    <label for="nama">Nama:</label>
                    <input type="text" id="nama" name="nama" placeholder="nama lengkap" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required>
                </p>
                <p>
                    <label for="alamat">Alamat:</label>
                    <textarea id="alamat" name="alamat" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
                </p>
                <p class="radio-group">
                    <label>Jenis Kelamin:</label><br>
                    <?php $jk = $siswa['jenis_kelamin']; ?>
                    <label><input type="radio" name="jenis_kelamin" value="laki-laki" <?php echo ($jk == 'laki-laki') ? "checked" : ""; ?> required> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="perempuan" <?php echo ($jk == 'perempuan') ? "checked" : ""; ?> required> Perempuan</label>
                </p>
                <p>
                    <label for="agama">Agama:</label>
                    <?php $agama = $siswa['agama']; ?>
                    <select id="agama" name="agama" required>
                        <option value="Islam" <?php echo (strcasecmp($agama, 'Islam') == 0) ? "selected" : ""; ?>>Islam</option>
                        <option value="Kristen" <?php echo (strcasecmp($agama, 'Kristen') == 0) ? "selected" : ""; ?>>Kristen</option>
                        <option value="Hindu" <?php echo (strcasecmp($agama, 'Hindu') == 0) ? "selected" : ""; ?>>Hindu</option>
                        <option value="Budha" <?php echo (strcasecmp($agama, 'Budha') == 0) ? "selected" : ""; ?>>Budha</option>
                        <option value="Atheis" <?php echo (strcasecmp($agama, 'Atheis') == 0) ? "selected" : ""; ?>>Atheis</option>
                    </select>
                </p>
                <p>
                    <label for="sekolah_asal">Sekolah Asal:</label>
                    <input type="text" id="sekolah_asal" name="sekolah_asal" placeholder="nama sekolah" value="<?php echo htmlspecialchars($siswa['sekolah_asal']); ?>" required>
                </p>
                <p>
                    <input type="submit" value="Simpan" name="simpan" class="btn">
                </p>
            </fieldset>
        </form>
    </div>
</body>
</html>

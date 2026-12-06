<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h3>Formulir Pendaftaran Siswa Baru</h3>
        </header>

        <nav>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="list-siswa.php">Pendaftar</a></li>
            </ul>
        </nav>

        <form action="proses-pendaftaran.php" method="POST">
            <fieldset>
                <p>
                    <label for="nama">Nama:</label>
                    <input type="text" id="nama" name="nama" placeholder="nama lengkap" required>
                </p>
                <p>
                    <label for="alamat">Alamat:</label>
                    <textarea id="alamat" name="alamat" placeholder="alamat lengkap" required></textarea>
                </p>
                <p class="radio-group">
                    <label>Jenis Kelamin:</label><br>
                    <label><input type="radio" name="jenis_kelamin" value="laki-laki" required> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="perempuan" required> Perempuan</label>
                </p>
                <p>
                    <label for="agama">Agama:</label>
                    <select id="agama" name="agama" required>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Atheis">Atheis</option>
                    </select>
                </p>
                <p>
                    <label for="sekolah_asal">Sekolah Asal:</label>
                    <input type="text" id="sekolah_asal" name="sekolah_asal" placeholder="nama sekolah" required>
                </p>
                <p>
                    <input type="submit" value="Daftar" name="daftar" class="btn">
                </p>
            </fieldset>
        </form>
    </div>
</body>
</html>

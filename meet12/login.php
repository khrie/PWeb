<?php

include("config.php");
include("auth.php");

if (is_logged_in()) {
    header('Location: list-siswa.php');
    exit;
}

$error = '';
if (isset($_GET['pesan']) && $_GET['pesan'] === 'wajib_login') {
    $error = 'Silakan login terlebih dahulu untuk melihat dan mengelola data pendaftar.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($db, trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $sql = "SELECT id_user, username, password, nama_lengkap FROM users WHERE username='$username' LIMIT 1";
        $query = mysqli_query($db, $sql);
        $user_data = $query ? mysqli_fetch_assoc($query) : null;

        if ($user_data && password_verify($password, $user_data['password'])) {
            session_regenerate_id(true);
            $_SESSION['id_user'] = (int) $user_data['id_user'];
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['nama_lengkap'] = $user_data['nama_lengkap'];
            header('Location: list-siswa.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panitia - PPDB SMAN Banua Kalsel</title>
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
                    <li><a href="list-siswa.php">Data Pendaftar</a></li>
                    <li><a href="login.php" class="active">Login</a></li>
                </ul>
            </nav>
        </div>
        <div class="hero-banner">
            <h1>Login Panitia PPDB</h1>
            <p>Masuk untuk mengelola data calon peserta didik baru</p>
        </div>
    </header>

    <main>
        <section class="login-box">
            <h2>Masuk ke Sistem</h2>

            <?php if ($error !== ''): ?>
                <p class="status-msg status-gagal"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn">Login</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>

            <div class="demo-info">
                <strong>Akun Panitia Demo:</strong><br>
                Username: <code>admin</code> | Password: <code>admin123</code>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SMAN Banua Kalsel. All rights reserved.</p>
    </footer>
</body>
</html>

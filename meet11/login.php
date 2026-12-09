<?php

include("config.php");
include("auth.php");

if (isset($_SESSION['id_user'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($db, trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $sql = "SELECT id_user, username, password, role FROM user WHERE username='$username' LIMIT 1";
        $query = mysqli_query($db, $sql);
        $user_data = $query ? mysqli_fetch_assoc($query) : null;

        if ($user_data && password_verify($password, $user_data['password'])) {
            session_regenerate_id(true);
            $_SESSION['id_user'] = (int) $user_data['id_user'];
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['role'] = $user_data['role'];
            header('Location: index.php');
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
    <title>Login - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="text-center fw-bold text-primary mb-1">LaundryCrafty</h3>
                        <p class="text-center text-muted small mb-4">Masuk ke sistem manajemen laundry</p>

                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form method="POST" action="login.php">
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <input type="text" id="username" name="username" class="form-control" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input type="password" id="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <div class="mt-3 p-2 bg-light border rounded small text-muted">
                            <div><strong>Demo Admin:</strong> admin / admin123</div>
                            <div><strong>Demo Kasir:</strong> kasir / kasir123</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

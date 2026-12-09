<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_role = $_SESSION['role'] ?? '';
$current_user = $_SESSION['username'] ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 no-print">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">LaundryCrafty</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'index.php' ? 'active fw-semibold' : ''; ?>" href="index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'pelanggan.php' ? 'active fw-semibold' : ''; ?>" href="pelanggan.php">Pelanggan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'transaksi.php' ? 'active fw-semibold' : ''; ?>" href="transaksi.php">Transaksi</a>
                </li>
                <?php if ($current_role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'layanan.php' ? 'active fw-semibold' : ''; ?>" href="layanan.php">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'laporan.php' ? 'active fw-semibold' : ''; ?>" href="laporan.php">Laporan</a>
                </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2 text-white">
                <span class="small"><?php echo htmlspecialchars($current_user); ?> (<?php echo htmlspecialchars($current_role); ?>)</span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

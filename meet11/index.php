<?php

include("config.php");
include("auth.php");
require_login();

$flash = get_flash();

$q_pel = mysqli_query($db, "SELECT COUNT(*) AS total FROM pelanggan");
$total_pelanggan = $q_pel ? (int) mysqli_fetch_assoc($q_pel)['total'] : 0;

$q_trx = mysqli_query($db, "SELECT COUNT(*) AS total FROM transaksi");
$total_transaksi = $q_trx ? (int) mysqli_fetch_assoc($q_trx)['total'] : 0;

$q_proses = mysqli_query($db, "SELECT COUNT(*) AS total FROM transaksi WHERE status='Proses'");
$transaksi_proses = $q_proses ? (int) mysqli_fetch_assoc($q_proses)['total'] : 0;

$q_bulan = mysqli_query($db, "SELECT COALESCE(SUM(total_harga), 0) AS total FROM transaksi WHERE MONTH(tanggal_masuk)=MONTH(CURDATE()) AND YEAR(tanggal_masuk)=YEAR(CURDATE())");
$pendapatan_bulan = $q_bulan ? (int) mysqli_fetch_assoc($q_bulan)['total'] : 0;

$rekap_harian = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $rekap_harian[$tgl] = 0;
}

$q_chart = mysqli_query($db, "SELECT tanggal_masuk, COALESCE(SUM(total_harga), 0) AS total FROM transaksi WHERE tanggal_masuk >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY tanggal_masuk");
if ($q_chart) {
    while ($r = mysqli_fetch_assoc($q_chart)) {
        if (isset($rekap_harian[$r['tanggal_masuk']])) {
            $rekap_harian[$r['tanggal_masuk']] = (int) $r['total'];
        }
    }
}

$max_pendapatan = max(1, max($rekap_harian));

$q_terbaru = mysqli_query($db, "SELECT t.*, p.nama, l.nama_layanan FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan JOIN layanan l ON t.id_layanan=l.id_layanan ORDER BY t.id_transaksi DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container pb-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
        <?php endif; ?>

        <h4 class="fw-bold mb-3">Dashboard LaundryCrafty</h4>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Pelanggan</div>
                        <div class="fs-4 fw-bold text-primary"><?php echo $total_pelanggan; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Transaksi</div>
                        <div class="fs-4 fw-bold text-primary"><?php echo $total_transaksi; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Sedang Diproses</div>
                        <div class="fs-4 fw-bold text-warning"><?php echo $transaksi_proses; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Pendapatan Bulan Ini</div>
                        <div class="fs-5 fw-bold text-success"><?php echo rupiah($pendapatan_bulan); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Grafik Pendapatan 7 Hari Terakhir</div>
            <div class="card-body">
                <div class="chart-wrap">
                    <?php foreach ($rekap_harian as $tgl => $total): ?>
                        <?php $bar_height = $total > 0 ? max(8, (int) round(($total / $max_pendapatan) * 120)) : 4; ?>
                        <div class="chart-col">
                            <div class="chart-amount"><?php echo $total > 0 ? number_format($total / 1000, 0) . 'rb' : '0'; ?></div>
                            <div class="chart-bar" style="height: <?php echo $bar_height; ?>px;" title="<?php echo $tgl . ': ' . rupiah($total); ?>"></div>
                            <div class="chart-label"><?php echo date('d/m', strtotime($tgl)); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Transaksi Terbaru</span>
                <a href="transaksi.php" class="btn btn-sm btn-primary">Kelola Transaksi</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Tgl Masuk</th>
                            <th>Berat</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($q_terbaru && mysqli_num_rows($q_terbaru) > 0): ?>
                            <?php while ($t = mysqli_fetch_assoc($q_terbaru)): ?>
                                <?php
                                $badge = 'warning text-dark';
                                if ($t['status'] === 'Selesai') {
                                    $badge = 'info text-dark';
                                } elseif ($t['status'] === 'Sudah Diambil') {
                                    $badge = 'success';
                                }
                                ?>
                                <tr>
                                    <td>#<?php echo (int) $t['id_transaksi']; ?></td>
                                    <td><?php echo htmlspecialchars($t['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($t['nama_layanan']); ?></td>
                                    <td><?php echo htmlspecialchars($t['tanggal_masuk']); ?></td>
                                    <td><?php echo htmlspecialchars($t['berat']); ?> kg</td>
                                    <td><?php echo rupiah($t['total_harga']); ?></td>
                                    <td><span class="badge bg-<?php echo $badge; ?>"><?php echo htmlspecialchars($t['status']); ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app.js"></script>
</body>
</html>

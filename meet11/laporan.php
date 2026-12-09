<?php

include("config.php");
include("auth.php");
require_admin();

$periode = $_GET['periode'] ?? '';
$dari = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');

if ($periode === 'hari') {
    $dari = date('Y-m-d');
    $sampai = date('Y-m-d');
} elseif ($periode === 'minggu') {
    $dari = date('Y-m-d', strtotime('-6 days'));
    $sampai = date('Y-m-d');
} elseif ($periode === 'bulan' || ($dari === '' && $sampai === '')) {
    $periode = 'bulan';
    $dari = date('Y-m-01');
    $sampai = date('Y-m-t');
}

if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari) !== 1) {
    $dari = date('Y-m-01');
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai) !== 1) {
    $sampai = date('Y-m-t');
}
if ($dari > $sampai) {
    $tmp = $dari;
    $dari = $sampai;
    $sampai = $tmp;
}

$sql = "SELECT t.*, p.nama, l.nama_layanan FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan JOIN layanan l ON t.id_layanan=l.id_layanan WHERE t.tanggal_masuk BETWEEN '$dari' AND '$sampai' ORDER BY t.tanggal_masuk DESC, t.id_transaksi DESC";
$query = mysqli_query($db, $sql);

$rows = [];
$total_berat = 0;
$total_pendapatan = 0;
if ($query) {
    while ($r = mysqli_fetch_assoc($query)) {
        $rows[] = $r;
        $total_berat += (float) $r['berat'];
        $total_pendapatan += (int) $r['total_harga'];
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container pb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h4 class="fw-bold mb-0">Laporan Keuangan</h4>
            <a href="api.php?action=laporan&dari=<?php echo urlencode($dari); ?>&sampai=<?php echo urlencode($sampai); ?>" target="_blank" class="btn btn-outline-primary btn-sm">Lihat API JSON</a>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="laporan.php?periode=hari" class="btn btn-sm <?php echo $periode === 'hari' ? 'btn-primary' : 'btn-outline-primary'; ?>">Harian (Hari Ini)</a>
                    <a href="laporan.php?periode=minggu" class="btn btn-sm <?php echo $periode === 'minggu' ? 'btn-primary' : 'btn-outline-primary'; ?>">Mingguan (7 Hari)</a>
                    <a href="laporan.php?periode=bulan" class="btn btn-sm <?php echo $periode === 'bulan' ? 'btn-primary' : 'btn-outline-primary'; ?>">Bulanan (Bulan Ini)</a>
                </div>

                <form method="GET" action="laporan.php" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="dari" class="form-label small fw-semibold">Dari Tanggal</label>
                        <input type="date" id="dari" name="dari" class="form-control form-control-sm" value="<?php echo htmlspecialchars($dari); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="sampai" class="form-label small fw-semibold">Sampai Tanggal</label>
                        <input type="date" id="sampai" name="sampai" class="form-control form-control-sm" value="<?php echo htmlspecialchars($sampai); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-sm">Tampilkan Laporan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Jumlah Transaksi</div>
                        <div class="fs-4 fw-bold text-primary"><?php echo count($rows); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Total Berat Cucian</div>
                        <div class="fs-4 fw-bold text-primary"><?php echo number_format($total_berat, 2, ',', '.'); ?> kg</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Total Pendapatan</div>
                        <div class="fs-4 fw-bold text-success"><?php echo rupiah($total_pendapatan); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                Rincian Transaksi (<?php echo htmlspecialchars($dari); ?> s/d <?php echo htmlspecialchars($sampai); ?>)
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tanggal Masuk</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Status</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rows) > 0): ?>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td>#<?php echo (int) $r['id_transaksi']; ?></td>
                                    <td><?php echo htmlspecialchars($r['tanggal_masuk']); ?></td>
                                    <td><?php echo htmlspecialchars($r['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_layanan']); ?></td>
                                    <td><?php echo htmlspecialchars($r['berat']); ?> kg</td>
                                    <td><?php echo htmlspecialchars($r['status']); ?></td>
                                    <td><?php echo rupiah($r['total_harga']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada transaksi pada rentang tanggal ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="6" class="text-end">Total Pendapatan</td>
                            <td><?php echo rupiah($total_pendapatan); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php

include("config.php");
include("auth.php");
require_login();

$id = (int) ($_GET['id'] ?? 0);
$sql = "SELECT t.*, p.nama, p.alamat, p.no_hp, l.nama_layanan, l.harga_per_kg FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan JOIN layanan l ON t.id_layanan=l.id_layanan WHERE t.id_transaksi=$id LIMIT 1";
$query = mysqli_query($db, $sql);
$data = $query ? mysqli_fetch_assoc($query) : null;

if (!$data) {
    set_flash('danger', 'Data transaksi tidak ditemukan.');
    header('Location: transaksi.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota #<?php echo (int) $data['id_transaksi']; ?> - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container pb-4">
        <div class="card shadow-sm nota-card">
            <div class="card-body p-4">
                <div class="text-center border-bottom pb-3 mb-3">
                    <h4 class="fw-bold text-primary mb-0">LaundryCrafty</h4>
                    <small class="text-muted">Nota Transaksi Laundry #<?php echo (int) $data['id_transaksi']; ?></small>
                </div>

                <table class="table table-sm table-borderless mb-3">
                    <tr>
                        <th class="text-muted" style="width: 40%;">Pelanggan</th>
                        <td>: <?php echo htmlspecialchars($data['nama']); ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">No. HP</th>
                        <td>: <?php echo htmlspecialchars($data['no_hp']); ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Alamat</th>
                        <td>: <?php echo htmlspecialchars($data['alamat']); ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal Masuk</th>
                        <td>: <?php echo htmlspecialchars($data['tanggal_masuk']); ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal Selesai</th>
                        <td>: <?php echo htmlspecialchars($data['tanggal_selesai']); ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Layanan</th>
                        <td>: <?php echo htmlspecialchars($data['nama_layanan']); ?> (<?php echo rupiah($data['harga_per_kg']); ?>/kg)</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Berat Cucian</th>
                        <td>: <?php echo htmlspecialchars($data['berat']); ?> kg</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>: <strong><?php echo htmlspecialchars($data['status']); ?></strong></td>
                    </tr>
                    <tr class="border-top">
                        <th class="pt-2 fs-5">Total Harga</th>
                        <td class="pt-2 fs-5 fw-bold text-primary">: <?php echo rupiah($data['total_harga']); ?></td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between no-print">
                    <a href="transaksi.php" class="btn btn-secondary">Kembali</a>
                    <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Nota</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

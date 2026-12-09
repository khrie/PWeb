<?php

include("config.php");
include("auth.php");
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $id_pelanggan = (int) ($_POST['id_pelanggan'] ?? 0);
        $id_layanan = (int) ($_POST['id_layanan'] ?? 0);
        $tgl_masuk = trim($_POST['tanggal_masuk'] ?? '');
        $tgl_selesai = trim($_POST['tanggal_selesai'] ?? '');
        $berat = (float) ($_POST['berat'] ?? 0);

        $valid_masuk = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_masuk) === 1;
        $valid_selesai = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_selesai) === 1;

        if ($id_pelanggan <= 0 || $id_layanan <= 0 || !$valid_masuk || !$valid_selesai || $berat <= 0 || $tgl_selesai < $tgl_masuk) {
            set_flash('danger', 'Data transaksi tidak valid. Periksa kembali input dan tanggal.');
        } else {
            $q_layanan = mysqli_query($db, "SELECT harga_per_kg FROM layanan WHERE id_layanan=$id_layanan LIMIT 1");
            $layanan_row = $q_layanan ? mysqli_fetch_assoc($q_layanan) : null;

            if (!$layanan_row) {
                set_flash('danger', 'Layanan tidak ditemukan.');
            } else {
                $total_harga = (int) round(((int) $layanan_row['harga_per_kg']) * $berat);
                $sql = "INSERT INTO transaksi (id_pelanggan, id_layanan, tanggal_masuk, tanggal_selesai, berat, total_harga, status) VALUES ($id_pelanggan, $id_layanan, '$tgl_masuk', '$tgl_selesai', $berat, $total_harga, 'Proses')";
                if (mysqli_query($db, $sql)) {
                    set_flash('success', 'Transaksi baru berhasil dicatat. Total: ' . rupiah($total_harga));
                } else {
                    set_flash('danger', 'Gagal menyimpan transaksi.');
                }
            }
        }
    } elseif ($aksi === 'update_status') {
        $id_trx = (int) ($_POST['id_transaksi'] ?? 0);
        $status = $_POST['status'] ?? '';
        $valid_status = in_array($status, ['Proses', 'Selesai', 'Sudah Diambil'], true);

        if ($id_trx > 0 && $valid_status) {
            $status_esc = mysqli_real_escape_string($db, $status);
            if (mysqli_query($db, "UPDATE transaksi SET status='$status_esc' WHERE id_transaksi=$id_trx")) {
                set_flash('success', 'Status transaksi #' . $id_trx . ' diperbarui menjadi ' . $status . '.');
            } else {
                set_flash('danger', 'Gagal memperbarui status transaksi.');
            }
        }
    }

    header('Location: transaksi.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if (mysqli_query($db, "DELETE FROM transaksi WHERE id_transaksi=$id_hapus")) {
        set_flash('success', 'Transaksi berhasil dihapus.');
    } else {
        set_flash('danger', 'Gagal menghapus transaksi.');
    }
    header('Location: transaksi.php');
    exit;
}

$pelanggan_list = mysqli_query($db, "SELECT id_pelanggan, nama FROM pelanggan ORDER BY nama ASC");
$layanan_list = mysqli_query($db, "SELECT id_layanan, nama_layanan, harga_per_kg FROM layanan ORDER BY id_layanan ASC");

$cari = trim($_GET['cari'] ?? '');
$tanggal = trim($_GET['tanggal'] ?? '');
$conditions = [];
if ($cari !== '') {
    $cari_esc = mysqli_real_escape_string($db, $cari);
    $conditions[] = "(p.nama LIKE '%$cari_esc%' OR l.nama_layanan LIKE '%$cari_esc%')";
}
if ($tanggal !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) === 1) {
    $conditions[] = "t.tanggal_masuk = '$tanggal'";
}
$where = count($conditions) > 0 ? ('WHERE ' . implode(' AND ', $conditions)) : '';

$sql_trx = "SELECT t.*, p.nama, l.nama_layanan FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan JOIN layanan l ON t.id_layanan=l.id_layanan $where ORDER BY t.id_transaksi DESC";
$q_trx = mysqli_query($db, $sql_trx);
$flash = get_flash();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container pb-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Catat Transaksi Laundry</div>
            <div class="card-body">
                <form id="transaksiForm" method="POST" action="transaksi.php" class="row g-3">
                    <input type="hidden" name="aksi" value="tambah">

                    <div class="col-md-4">
                        <label for="id_pelanggan" class="form-label fw-semibold">Pelanggan</label>
                        <select id="id_pelanggan" name="id_pelanggan" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php if ($pelanggan_list): while ($p = mysqli_fetch_assoc($pelanggan_list)): ?>
                                <option value="<?php echo (int) $p['id_pelanggan']; ?>"><?php echo htmlspecialchars($p['nama']); ?></option>
                            <?php endwhile; endif; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="id_layanan" class="form-label fw-semibold">Jenis Layanan</label>
                        <select id="id_layanan" name="id_layanan" class="form-select" required>
                            <option value="">-- Pilih Layanan --</option>
                            <?php if ($layanan_list): while ($l = mysqli_fetch_assoc($layanan_list)): ?>
                                <option value="<?php echo (int) $l['id_layanan']; ?>" data-harga="<?php echo (int) $l['harga_per_kg']; ?>">
                                    <?php echo htmlspecialchars($l['nama_layanan']) . ' (' . rupiah($l['harga_per_kg']) . '/kg)'; ?>
                                </option>
                            <?php endwhile; endif; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="berat" class="form-label fw-semibold">Berat (kg)</label>
                        <input type="number" id="berat" name="berat" step="0.1" min="0.1" class="form-control" placeholder="Contoh: 2.5" required>
                    </div>

                    <div class="col-md-4">
                        <label for="tanggal_masuk" class="form-label fw-semibold">Tanggal Masuk</label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label for="tanggal_selesai" class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control" value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label for="estimasi_harga" class="form-label fw-semibold">Estimasi Total Harga</label>
                        <input type="text" id="estimasi_harga" class="form-control bg-light fw-bold" value="Rp 0" readonly>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Transaksi</div>
            <div class="card-body">
                <form method="GET" action="transaksi.php" class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama pelanggan atau layanan..." value="<?php echo htmlspecialchars($cari); ?>">
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="tanggal" class="form-control form-control-sm" value="<?php echo htmlspecialchars($tanggal); ?>">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                        <?php if ($cari !== '' || $tanggal !== ''): ?>
                            <a href="transaksi.php" class="btn btn-sm btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Masuk</th>
                                <th>Selesai</th>
                                <th>Berat</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($q_trx && mysqli_num_rows($q_trx) > 0): ?>
                                <?php while ($t = mysqli_fetch_assoc($q_trx)): ?>
                                    <tr>
                                        <td>#<?php echo (int) $t['id_transaksi']; ?></td>
                                        <td><?php echo htmlspecialchars($t['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($t['nama_layanan']); ?></td>
                                        <td><?php echo htmlspecialchars($t['tanggal_masuk']); ?></td>
                                        <td><?php echo htmlspecialchars($t['tanggal_selesai']); ?></td>
                                        <td><?php echo htmlspecialchars($t['berat']); ?> kg</td>
                                        <td><?php echo rupiah($t['total_harga']); ?></td>
                                        <td>
                                            <form method="POST" action="transaksi.php" class="d-flex gap-1">
                                                <input type="hidden" name="aksi" value="update_status">
                                                <input type="hidden" name="id_transaksi" value="<?php echo (int) $t['id_transaksi']; ?>">
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="Proses" <?php echo $t['status'] === 'Proses' ? 'selected' : ''; ?>>Proses</option>
                                                    <option value="Selesai" <?php echo $t['status'] === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                                    <option value="Sudah Diambil" <?php echo $t['status'] === 'Sudah Diambil' ? 'selected' : ''; ?>>Sudah Diambil</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="text-nowrap">
                                            <a href="nota.php?id=<?php echo (int) $t['id_transaksi']; ?>" class="btn btn-info btn-sm text-white">Nota</a>
                                            <a href="transaksi.php?hapus=<?php echo (int) $t['id_transaksi']; ?>" class="btn btn-danger btn-sm" data-confirm="Hapus transaksi ini?">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="9" class="text-center text-muted py-3">Data transaksi tidak ditemukan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app.js"></script>
</body>
</html>

<?php

include("config.php");
include("auth.php");
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id_layanan'] ?? 0);
    $nama = mysqli_real_escape_string($db, trim($_POST['nama_layanan'] ?? ''));
    $harga = (int) ($_POST['harga_per_kg'] ?? 0);

    if ($nama === '' || $harga <= 0) {
        set_flash('danger', 'Nama layanan dan harga per kg harus valid.');
    } elseif ($id > 0) {
        $sql = "UPDATE layanan SET nama_layanan='$nama', harga_per_kg=$harga WHERE id_layanan=$id";
        if (mysqli_query($db, $sql)) {
            set_flash('success', 'Layanan berhasil diperbarui.');
        } else {
            set_flash('danger', 'Gagal memperbarui layanan.');
        }
    } else {
        $sql = "INSERT INTO layanan (nama_layanan, harga_per_kg) VALUES ('$nama', $harga)";
        if (mysqli_query($db, $sql)) {
            set_flash('success', 'Layanan baru berhasil ditambahkan.');
        } else {
            set_flash('danger', 'Gagal menambahkan layanan.');
        }
    }

    header('Location: layanan.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $cek = mysqli_query($db, "SELECT COUNT(*) AS total FROM transaksi WHERE id_layanan=$id_hapus");
    $dipakai = $cek ? (int) mysqli_fetch_assoc($cek)['total'] : 0;

    if ($dipakai > 0) {
        set_flash('danger', 'Layanan tidak dapat dihapus karena masih digunakan pada transaksi.');
    } else {
        if (mysqli_query($db, "DELETE FROM layanan WHERE id_layanan=$id_hapus")) {
            set_flash('success', 'Layanan berhasil dihapus.');
        } else {
            set_flash('danger', 'Gagal menghapus layanan.');
        }
    }
    header('Location: layanan.php');
    exit;
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $q_edit = mysqli_query($db, "SELECT * FROM layanan WHERE id_layanan=$id_edit LIMIT 1");
    if ($q_edit && mysqli_num_rows($q_edit) > 0) {
        $edit_data = mysqli_fetch_assoc($q_edit);
    }
}

$q_list = mysqli_query($db, "SELECT * FROM layanan ORDER BY id_layanan ASC");
$flash = get_flash();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container pb-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">
                        <?php echo $edit_data ? 'Edit Layanan' : 'Tambah Layanan'; ?>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="layanan.php">
                            <input type="hidden" name="id_layanan" value="<?php echo $edit_data ? (int) $edit_data['id_layanan'] : 0; ?>">
                            <div class="mb-3">
                                <label for="nama_layanan" class="form-label fw-semibold">Nama Layanan</label>
                                <input type="text" id="nama_layanan" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Kering" value="<?php echo $edit_data ? htmlspecialchars($edit_data['nama_layanan']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga_per_kg" class="form-label fw-semibold">Harga per Kg (Rp)</label>
                                <input type="number" id="harga_per_kg" name="harga_per_kg" min="1000" step="500" class="form-control" value="<?php echo $edit_data ? (int) $edit_data['harga_per_kg'] : ''; ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <?php echo $edit_data ? 'Simpan Perubahan' : 'Simpan Layanan'; ?>
                            </button>
                            <?php if ($edit_data): ?>
                                <a href="layanan.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">Daftar Jenis Layanan</div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Layanan</th>
                                    <th>Harga / Kg</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($q_list && mysqli_num_rows($q_list) > 0): ?>
                                    <?php $no = 1; while ($row = mysqli_fetch_assoc($q_list)): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_layanan']); ?></td>
                                            <td><?php echo rupiah($row['harga_per_kg']); ?></td>
                                            <td class="text-nowrap">
                                                <a href="layanan.php?edit=<?php echo (int) $row['id_layanan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="layanan.php?hapus=<?php echo (int) $row['id_layanan']; ?>" class="btn btn-danger btn-sm" data-confirm="Hapus layanan ini?">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada layanan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app.js"></script>
</body>
</html>

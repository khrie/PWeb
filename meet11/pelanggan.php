<?php

include("config.php");
include("auth.php");
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id_pelanggan'] ?? 0);
    $nama = mysqli_real_escape_string($db, trim($_POST['nama'] ?? ''));
    $alamat = mysqli_real_escape_string($db, trim($_POST['alamat'] ?? ''));
    $no_hp = mysqli_real_escape_string($db, trim($_POST['no_hp'] ?? ''));

    if ($nama === '' || $alamat === '' || $no_hp === '') {
        set_flash('danger', 'Semua kolom pelanggan wajib diisi.');
    } elseif ($id > 0) {
        $sql = "UPDATE pelanggan SET nama='$nama', alamat='$alamat', no_hp='$no_hp' WHERE id_pelanggan=$id";
        if (mysqli_query($db, $sql)) {
            set_flash('success', 'Data pelanggan berhasil diperbarui.');
        } else {
            set_flash('danger', 'Gagal memperbarui data pelanggan.');
        }
    } else {
        $sql = "INSERT INTO pelanggan (nama, alamat, no_hp) VALUES ('$nama', '$alamat', '$no_hp')";
        if (mysqli_query($db, $sql)) {
            set_flash('success', 'Pelanggan baru berhasil ditambahkan.');
        } else {
            set_flash('danger', 'Gagal menambahkan pelanggan.');
        }
    }

    header('Location: pelanggan.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $cek = mysqli_query($db, "SELECT COUNT(*) AS total FROM transaksi WHERE id_pelanggan=$id_hapus");
    $dipakai = $cek ? (int) mysqli_fetch_assoc($cek)['total'] : 0;

    if ($dipakai > 0) {
        set_flash('danger', 'Pelanggan tidak dapat dihapus karena masih memiliki riwayat transaksi.');
    } else {
        if (mysqli_query($db, "DELETE FROM pelanggan WHERE id_pelanggan=$id_hapus")) {
            set_flash('success', 'Data pelanggan berhasil dihapus.');
        } else {
            set_flash('danger', 'Gagal menghapus data pelanggan.');
        }
    }
    header('Location: pelanggan.php');
    exit;
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $q_edit = mysqli_query($db, "SELECT * FROM pelanggan WHERE id_pelanggan=$id_edit LIMIT 1");
    if ($q_edit && mysqli_num_rows($q_edit) > 0) {
        $edit_data = mysqli_fetch_assoc($q_edit);
    }
}

$cari = trim($_GET['cari'] ?? '');
$where = '';
if ($cari !== '') {
    $cari_esc = mysqli_real_escape_string($db, $cari);
    $where = "WHERE nama LIKE '%$cari_esc%' OR no_hp LIKE '%$cari_esc%'";
}

$q_list = mysqli_query($db, "SELECT * FROM pelanggan $where ORDER BY id_pelanggan DESC");
$flash = get_flash();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan - LaundryCrafty</title>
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
                        <?php echo $edit_data ? 'Edit Pelanggan' : 'Tambah Pelanggan'; ?>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="pelanggan.php">
                            <input type="hidden" name="id_pelanggan" value="<?php echo $edit_data ? (int) $edit_data['id_pelanggan'] : 0; ?>">
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" class="form-control" value="<?php echo $edit_data ? htmlspecialchars($edit_data['nama']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="no_hp" class="form-label fw-semibold">No. HP</label>
                                <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?php echo $edit_data ? htmlspecialchars($edit_data['no_hp']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label fw-semibold">Alamat</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="3" required><?php echo $edit_data ? htmlspecialchars($edit_data['alamat']) : ''; ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <?php echo $edit_data ? 'Simpan Perubahan' : 'Simpan Pelanggan'; ?>
                            </button>
                            <?php if ($edit_data): ?>
                                <a href="pelanggan.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">Daftar Pelanggan</div>
                    <div class="card-body">
                        <form method="GET" action="pelanggan.php" class="row g-2 mb-3">
                            <div class="col-sm-8">
                                <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama atau no. HP..." value="<?php echo htmlspecialchars($cari); ?>">
                            </div>
                            <div class="col-sm-4 d-flex gap-2">
                                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                                <?php if ($cari !== ''): ?>
                                    <a href="pelanggan.php" class="btn btn-sm btn-outline-secondary">Reset</a>
                                <?php endif; ?>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>No. HP</th>
                                        <th>Alamat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($q_list && mysqli_num_rows($q_list) > 0): ?>
                                        <?php $no = 1; while ($row = mysqli_fetch_assoc($q_list)): ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                                <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                                                <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                                <td class="text-nowrap">
                                                    <a href="pelanggan.php?edit=<?php echo (int) $row['id_pelanggan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                                    <a href="pelanggan.php?hapus=<?php echo (int) $row['id_pelanggan']; ?>" class="btn btn-danger btn-sm" data-confirm="Hapus data pelanggan ini?">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center text-muted py-3">Data pelanggan tidak ditemukan.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app.js"></script>
</body>
</html>

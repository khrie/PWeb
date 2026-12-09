<?php

include("config.php");
include("auth.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['id_user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET' && $action === 'pelanggan') {
    $q = mysqli_query($db, "SELECT id_pelanggan, nama, alamat, no_hp FROM pelanggan ORDER BY id_pelanggan DESC");
    $data = [];
    while ($q && $r = mysqli_fetch_assoc($q)) {
        $data[] = $r;
    }
    echo json_encode(['status' => 'ok', 'data' => $data]);
    exit;
}

if ($method === 'GET' && $action === 'transaksi') {
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $q = mysqli_query($db, "SELECT t.*, p.nama, l.nama_layanan FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan JOIN layanan l ON t.id_layanan=l.id_layanan WHERE t.id_transaksi=$id LIMIT 1");
        $row = $q ? mysqli_fetch_assoc($q) : null;
        if (!$row) {
            http_response_code(404);
            echo json_encode(['error' => 'Transaksi tidak ditemukan']);
            exit;
        }
        echo json_encode(['status' => 'ok', 'data' => $row]);
        exit;
    }

    $q = mysqli_query($db, "SELECT t.*, p.nama, l.nama_layanan FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan JOIN layanan l ON t.id_layanan=l.id_layanan ORDER BY t.id_transaksi DESC");
    $data = [];
    while ($q && $r = mysqli_fetch_assoc($q)) {
        $data[] = $r;
    }
    echo json_encode(['status' => 'ok', 'data' => $data]);
    exit;
}

if ($method === 'GET' && $action === 'laporan') {
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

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
        $dari = date('Y-m-01');
        $sampai = date('Y-m-t');
    }

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari) !== 1 || preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai) !== 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Format tanggal harus YYYY-MM-DD']);
        exit;
    }

    $q = mysqli_query($db, "SELECT t.id_transaksi, p.nama, l.nama_layanan, t.tanggal_masuk, t.tanggal_selesai, t.berat, t.total_harga, t.status FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan JOIN layanan l ON t.id_layanan=l.id_layanan WHERE t.tanggal_masuk BETWEEN '$dari' AND '$sampai' ORDER BY t.tanggal_masuk DESC");
    $data = [];
    $total_pendapatan = 0;
    while ($q && $r = mysqli_fetch_assoc($q)) {
        $total_pendapatan += (int) $r['total_harga'];
        $data[] = $r;
    }

    echo json_encode([
        'status' => 'ok',
        'dari' => $dari,
        'sampai' => $sampai,
        'total_transaksi' => count($data),
        'total_pendapatan' => $total_pendapatan,
        'data' => $data
    ]);
    exit;
}

if ($method === 'POST' && $action === 'transaksi') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    $id_pelanggan = (int) ($input['id_pelanggan'] ?? 0);
    $id_layanan = (int) ($input['id_layanan'] ?? 0);
    $tgl_masuk = trim($input['tanggal_masuk'] ?? date('Y-m-d'));
    $tgl_selesai = trim($input['tanggal_selesai'] ?? date('Y-m-d', strtotime('+2 days')));
    $berat = (float) ($input['berat'] ?? 0);

    if ($id_pelanggan <= 0 || $id_layanan <= 0 || $berat <= 0 || preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_masuk) !== 1 || preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_selesai) !== 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Input transaksi tidak valid']);
        exit;
    }

    $q_l = mysqli_query($db, "SELECT harga_per_kg FROM layanan WHERE id_layanan=$id_layanan LIMIT 1");
    $l_row = $q_l ? mysqli_fetch_assoc($q_l) : null;
    if (!$l_row) {
        http_response_code(404);
        echo json_encode(['error' => 'Layanan tidak ditemukan']);
        exit;
    }

    $total = (int) round(((int) $l_row['harga_per_kg']) * $berat);
    $sql = "INSERT INTO transaksi (id_pelanggan, id_layanan, tanggal_masuk, tanggal_selesai, berat, total_harga, status) VALUES ($id_pelanggan, $id_layanan, '$tgl_masuk', '$tgl_selesai', $berat, $total, 'Proses')";
    if (mysqli_query($db, $sql)) {
        http_response_code(201);
        echo json_encode(['status' => 'ok', 'id_transaksi' => (int) mysqli_insert_id($db), 'total_harga' => $total]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Gagal menyimpan transaksi']);
    }
    exit;
}

if ($method === 'PUT' && $action === 'transaksi' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $input = json_decode(file_get_contents('php://input'), true);
    $status = $input['status'] ?? '';

    if (!in_array($status, ['Proses', 'Selesai', 'Sudah Diambil'], true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Status tidak valid']);
        exit;
    }

    $status_esc = mysqli_real_escape_string($db, $status);
    if (mysqli_query($db, "UPDATE transaksi SET status='$status_esc' WHERE id_transaksi=$id") && mysqli_affected_rows($db) >= 0) {
        echo json_encode(['status' => 'ok', 'id_transaksi' => $id, 'new_status' => $status]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Gagal memperbarui status']);
    }
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Endpoint atau method tidak valid']);
?>

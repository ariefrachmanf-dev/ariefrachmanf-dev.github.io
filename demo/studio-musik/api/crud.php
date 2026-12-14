<?php
// Endpoint CRUD dasar StudioMusik untuk XAMPP.
// Contoh pakai (di laptop, setelah folder ini ada di htdocs):
//   GET    api/crud.php?tabel=alat_musik            -> daftar semua
//   GET    api/crud.php?tabel=member&id=1           -> satu baris
//   POST   api/crud.php?tabel=studio                -> tambah (body JSON)
//   PUT    api/crud.php?tabel=booking&id=1          -> ubah   (body JSON)
//   DELETE api/crud.php?tabel=alat_musik&id=1       -> hapus
//
// CATATAN KEAMANAN: ini contoh belajar untuk lokal. Sebelum dipakai beneran
// di internet, tambahkan login admin, validasi input, dan batasi akses.
declare(strict_types=1);

require __DIR__ . '/koneksi.php';

header('Content-Type: application/json; charset=utf-8');

// Whitelist tabel + kolom yang boleh ditulis. Nama tabel/kolom tidak pernah
// diambil mentah dari input user.
$TABEL = [
    'alat_musik' => ['nama', 'kategori', 'harga_per_hari', 'stok', 'kondisi'],
    'member'     => ['nama', 'telepon', 'email', 'status', 'bergabung'],
    'studio'     => ['nama', 'kapasitas', 'harga_per_jam', 'fasilitas', 'status'],
    'booking'    => ['kode', 'member_id', 'item', 'tanggal', 'jam', 'durasi', 'total', 'status'],
];

$tabel  = $_GET['tabel'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

if (!isset($TABEL[$tabel])) {
    http_response_code(400);
    echo json_encode(['error' => 'Parameter tabel tidak dikenal. Pilihan: ' . implode(', ', array_keys($TABEL))]);
    exit;
}
$kolom = $TABEL[$tabel];

function bodyJson(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '[]', true);
    return is_array($data) ? $data : [];
}

try {
    if ($method === 'GET' && $id === null) {
        $rows = $pdo->query("SELECT * FROM `{$tabel}` ORDER BY id DESC")->fetchAll();
        echo json_encode(['data' => $rows]);
    } elseif ($method === 'GET') {
        $stmt = $pdo->prepare("SELECT * FROM `{$tabel}` WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) { http_response_code(404); echo json_encode(['error' => 'Data tidak ditemukan.']); exit; }
        echo json_encode(['data' => $row]);
    } elseif ($method === 'POST' || $method === 'PUT') {
        $input = array_intersect_key(bodyJson(), array_flip($kolom));
        if ($input === []) {
            http_response_code(400);
            echo json_encode(['error' => 'Tidak ada kolom valid di body JSON.']);
            exit;
        }
        if ($method === 'POST') {
            $names = implode(', ', array_map(fn ($c) => "`{$c}`", array_keys($input)));
            $marks = implode(', ', array_fill(0, count($input), '?'));
            $stmt = $pdo->prepare("INSERT INTO `{$tabel}` ({$names}) VALUES ({$marks})");
            $stmt->execute(array_values($input));
            http_response_code(201);
            echo json_encode(['data' => ['id' => (int) $pdo->lastInsertId()] + $input]);
        } else {
            if ($id === null) { http_response_code(400); echo json_encode(['error' => 'PUT butuh parameter id.']); exit; }
            $sets = implode(', ', array_map(fn ($c) => "`{$c}` = ?", array_keys($input)));
            $stmt = $pdo->prepare("UPDATE `{$tabel}` SET {$sets} WHERE id = ?");
            $stmt->execute([...array_values($input), $id]);
            echo json_encode(['data' => ['id' => $id] + $input, 'terpengaruh' => $stmt->rowCount()]);
        }
    } elseif ($method === 'DELETE') {
        if ($id === null) { http_response_code(400); echo json_encode(['error' => 'DELETE butuh parameter id.']); exit; }
        $stmt = $pdo->prepare("DELETE FROM `{$tabel}` WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['terhapus' => $stmt->rowCount()]);
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method tidak didukung.']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Query gagal. Cek struktur tabel (api/db_studio_musik.sql) dan data yang dikirim.']);
}

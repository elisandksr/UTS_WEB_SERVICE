<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

// Data produk statis (simulasi database)
$produk = [
    ["id" => "P001", "nama" => "Beras Premium 5kg",    "harga" => 75000,  "stok" => 120, "kategori" => "Sembako"],
    ["id" => "P002", "nama" => "Minyak Goreng 2L",     "harga" => 38000,  "stok" => 85,  "kategori" => "Sembako"],
    ["id" => "P003", "nama" => "Gula Pasir 1kg",       "harga" => 17000,  "stok" => 200, "kategori" => "Sembako"],
    ["id" => "P004", "nama" => "Sabun Mandi Lifebuoy", "harga" => 5500,   "stok" => 300, "kategori" => "Kebersihan"],
    ["id" => "P005", "nama" => "Detergen Rinso 1kg",   "harga" => 22000,  "stok" => 0,   "kategori" => "Kebersihan"],
    ["id" => "P006", "nama" => "Susu Ultra 1L",        "harga" => 19500,  "stok" => 60,  "kategori" => "Minuman"],
];

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// ========== GET: Ambil semua produk ==========
if ($method === 'GET' && $action === 'get_all') {
    echo json_encode([
        "status"  => "success",
        "message" => "Data produk berhasil diambil",
        "data"    => $produk
    ]);

// ========== GET: Cari produk by ID ==========
} elseif ($method === 'GET' && $action === 'get_by_id') {
    $id = isset($_GET['id']) ? $_GET['id'] : '';
    $found = null;
    foreach ($produk as $p) {
        if ($p['id'] === $id) { $found = $p; break; }
    }
    if ($found) {
        echo json_encode(["status" => "success", "data" => $found]);
    } else {
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Produk tidak ditemukan"]);
    }

// ========== POST: Tambah produk baru (Admin) ==========
} elseif ($method === 'POST' && $action === 'tambah') {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!isset($input['nama'], $input['harga'], $input['stok'], $input['kategori'])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
    } else {
        $baru = [
            "id"       => "P" . str_pad(count($produk) + 1, 3, "0", STR_PAD_LEFT),
            "nama"     => $input['nama'],
            "harga"    => (int)$input['harga'],
            "stok"     => (int)$input['stok'],
            "kategori" => $input['kategori']
        ];
        echo json_encode([
            "status"  => "success",
            "message" => "Produk berhasil ditambahkan",
            "data"    => $baru
        ]);
    }

// ========== PUT: Update stok produk ==========
} elseif ($method === 'PUT' && $action === 'update_stok') {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!isset($input['id'], $input['stok'])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "ID dan stok wajib diisi"]);
    } else {
        echo json_encode([
            "status"  => "success",
            "message" => "Stok produk ID " . $input['id'] . " berhasil diperbarui",
            "stok_baru" => (int)$input['stok']
        ]);
    }

// ========== DELETE: Hapus produk ==========
} elseif ($method === 'DELETE' && $action === 'hapus') {
    $id = isset($_GET['id']) ? $_GET['id'] : '';
    if (!$id) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "ID produk wajib diisi"]);
    } else {
        echo json_encode([
            "status"  => "success",
            "message" => "Produk ID $id berhasil dihapus"
        ]);
    }

// ========== Default ==========
} else {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "Action tidak dikenali. Gunakan: get_all, get_by_id, tambah, update_stok, hapus"
    ]);
}
?>
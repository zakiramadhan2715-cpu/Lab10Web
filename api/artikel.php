<?php
/**
 * Praktikum 12 - REST API artikel (JSON murni, terpisah dari template HTML).
 *
 *   GET    api/artikel.php          daftar artikel                 200
 *   GET    api/artikel.php?id=5     satu artikel                   200 / 404
 *   POST   api/artikel.php          buat artikel   (login + CSRF)  201
 *   PUT    api/artikel.php?id=5     ganti judul+isi (login + CSRF) 200 / 404
 *   PATCH  api/artikel.php?id=5     ubah sebagian  (login + CSRF)  200 / 404
 *   DELETE api/artikel.php?id=5     hapus          (login + CSRF)  200 / 404
 *
 * Status lain: 400 input tidak valid, 401 belum login, 403 token CSRF salah,
 * 405 method tidak didukung, 500 kesalahan server (pesan umum, detail hanya di error_log).
 */
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const ALLOWED_METHODS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
const JUDUL_MAX = 150;      // sama dengan VARCHAR(150) pada tabel artikel
const ISI_MAX_BYTES = 65535; // kapasitas kolom TEXT
const BODY_MAX_BYTES = 200000;

function json_out(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(int $status, string $message): never
{
    json_out($status, ['success' => false, 'message' => $message]);
}

/** Session dibuka read-only (tanpa lock), dengan pengaturan cookie yang sama seperti index.php. */
function api_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start(['read_and_close' => true]);
}

/** Wajib login (401 JSON, bukan redirect HTML) dan token CSRF valid (403). */
function require_write_access(): void
{
    api_session();
    if (empty($_SESSION['user'])) {
        fail(401, 'Silakan login terlebih dahulu');
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $valid = is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
    if (!$valid) {
        fail(403, 'Token CSRF tidak valid. Muat ulang halaman lalu coba lagi');
    }
}

/** ID dari query string, harus integer >= 1. */
function read_id(bool $required): ?int
{
    if (!isset($_GET['id'])) {
        if ($required) fail(400, 'ID tidak valid');
        return null;
    }
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) fail(400, 'ID tidak valid');
    return $id;
}

/** Membaca body JSON mentah (php://input) menjadi array. */
function read_json_body(): array
{
    $raw = file_get_contents('php://input', false, null, 0, BODY_MAX_BYTES + 1);
    if ($raw === false || strlen($raw) > BODY_MAX_BYTES) fail(400, 'Body request terlalu besar');
    $data = json_decode($raw, true);
    if (!is_array($data) || array_is_list($data)) fail(400, 'Body harus berupa objek JSON yang valid');
    return $data;
}

/**
 * Validasi judul/isi dari input. $mustHaveAll = true untuk POST/PUT (keduanya wajib),
 * false untuk PATCH (minimal satu field). Mengembalikan field yang sudah di-trim.
 */
function validate_artikel(array $in, bool $mustHaveAll): array
{
    $out = [];
    foreach (['judul', 'isi'] as $f) {
        if (!array_key_exists($f, $in)) continue;
        if (!is_string($in[$f])) fail(400, ucfirst($f) . ' harus berupa teks');
        $out[$f] = trim($in[$f]);
        if ($out[$f] === '') fail(400, 'Judul dan isi wajib diisi');
    }
    if ($mustHaveAll && count($out) < 2) fail(400, 'Judul dan isi wajib diisi');
    if (!$out) fail(400, 'Kirim minimal salah satu field: judul atau isi');

    if (isset($out['judul']) && mb_strlen($out['judul'], 'UTF-8') > JUDUL_MAX) {
        fail(400, 'Judul maksimal ' . JUDUL_MAX . ' karakter');
    }
    if (isset($out['isi']) && strlen($out['isi']) > ISI_MAX_BYTES) {
        fail(400, 'Isi terlalu panjang');
    }
    return $out;
}

/* ---------- Dispatcher ---------- */

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (!in_array($method, ALLOWED_METHODS, true)) {
    header('Allow: ' . implode(', ', ALLOWED_METHODS));
    fail(405, 'Method tidak diizinkan');
}

try {
    if ($method === 'GET') {
        $id = read_id(false);
        $db = new Database();
        if ($id === null) {
            json_out(200, ['success' => true, 'data' => $db->getArtikelApi()]);
        }
        $row = $db->getArtikelApiById($id);
        if (!$row) fail(404, 'Artikel tidak ditemukan');
        json_out(200, ['success' => true, 'data' => $row]);
    }

    // Semua method di bawah mengubah data: autentikasi dulu, baru validasi input.
    require_write_access();

    if ($method === 'POST') {
        $in = validate_artikel(read_json_body(), true);
        $db = new Database();
        $newId = $db->insertArtikelApi($in['judul'], $in['isi']);
        header('Location: ' . $_SERVER['SCRIPT_NAME'] . '?id=' . $newId);
        json_out(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id'      => $newId,
            'data'    => $db->getArtikelApiById($newId),
        ]);
    }

    $id = read_id(true);

    if ($method === 'PUT' || $method === 'PATCH') {
        $in = validate_artikel(read_json_body(), $method === 'PUT');
        $db = new Database();
        if (!$db->updateArtikelApi($id, $in)) fail(404, 'Artikel tidak ditemukan');
        json_out(200, [
            'success' => true,
            'message' => 'Artikel berhasil diperbarui',
            'data'    => $db->getArtikelApiById($id),
        ]);
    }

    // DELETE
    $db = new Database();
    if (!$db->deleteArtikel($id)) fail(404, 'Artikel tidak ditemukan');
    json_out(200, ['success' => true, 'message' => 'Artikel berhasil dihapus', 'id' => $id]);
} catch (Throwable $e) {
    error_log($e->getMessage()); // detail hanya di log server, tidak dikirim ke client
    fail(500, 'Terjadi kesalahan pada server');
}

<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
if ($_SERVER["REQUEST_METHOD"] !== "POST") redirect("kategori/index");

if (!csrf_valid()) {
    flash("Gagal: sesi tidak valid.", "err");
    redirect("kategori/index");
}

$id = (int)($_POST["id"] ?? 0);
$db = new Database();
if ($db->deleteKategori($id)) flash("Berhasil: kategori dihapus.");
else flash("Gagal: kategori tidak ditemukan.", "err");
redirect("kategori/index");

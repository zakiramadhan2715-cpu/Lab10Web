<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
if ($_SERVER["REQUEST_METHOD"] !== "POST") redirect("artikel/index");

if (!csrf_valid()) {
    flash("Gagal: sesi tidak valid.", "err");
    redirect("artikel/index");
}

$id = (int)($_POST["id"] ?? 0);
$db = new Database();
if ($db->deleteArtikel($id)) flash("Berhasil: artikel dihapus.");
else flash("Gagal: artikel tidak ditemukan.", "err");
redirect("artikel/index");

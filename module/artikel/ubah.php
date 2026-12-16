<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$artikel = $id > 0 ? $db->getArtikel($id) : null;

if (!$artikel) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    echo '<p><a href="' . e(url("artikel/index")) . '">Kembali ke daftar</a></p>';
    return;
}

$opsiKategori = artikel_opsi_kategori($db);
$errors = [];
$values = artikel_dari_db($artikel);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = artikel_input();
    if (!csrf_valid()) {
        $errors["_form"] = "Sesi tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        $errors = artikel_validasi($values, $opsiKategori);
        if (!$errors) {
            try {
                $kid = $values["kategori_id"] === "" ? null : (int)$values["kategori_id"];
                $db->updateArtikel($id, $values["judul"], $kid, $values["status"],
                                   implode(",", $values["tag"]), $values["isi"]);
                flash("Berhasil: artikel diperbarui.");
                redirect("artikel/index");
            } catch (mysqli_sql_exception $ex) {
                error_log($ex->getMessage());
                $errors["_form"] = "Gagal memperbarui artikel.";
            }
        }
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if (!empty($errors["_form"])): ?>
    <p class="flash err"><?= e($errors["_form"]) ?></p>
<?php elseif ($errors): ?>
    <p class="flash err">Periksa kembali isian yang ditandai merah.</p>
<?php endif; ?>
<?php artikel_build_form("Simpan Perubahan", $values, $errors, $opsiKategori)->displayForm(); ?>

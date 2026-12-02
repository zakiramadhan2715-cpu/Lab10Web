<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
require_once __DIR__ . "/_form.php";

$db = new Database();
$opsiKategori = artikel_opsi_kategori($db);
$errors = [];
$values = artikel_nilai_awal();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = artikel_input(); // data input dipertahankan jika validasi gagal
    if (!csrf_valid()) {
        $errors["_form"] = "Sesi tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        $errors = artikel_validasi($values, $opsiKategori);
        if (!$errors) {
            try {
                $kid = $values["kategori_id"] === "" ? null : (int)$values["kategori_id"];
                $db->insertArtikel($values["judul"], $kid, $values["status"],
                                   implode(",", $values["tag"]), $values["isi"]);
                flash("Berhasil: artikel disimpan.");
                redirect("artikel/index");
            } catch (mysqli_sql_exception $ex) {
                error_log($ex->getMessage());
                $errors["_form"] = "Gagal menyimpan artikel.";
            }
        }
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if (!empty($errors["_form"])): ?>
    <p class="flash err"><?= e($errors["_form"]) ?></p>
<?php elseif ($errors): ?>
    <p class="flash err">Periksa kembali isian yang ditandai merah.</p>
<?php endif; ?>
<?php artikel_build_form("Simpan", $values, $errors, $opsiKategori)->displayForm(); ?>

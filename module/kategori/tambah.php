<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
require_once __DIR__ . "/_form.php";

$db = new Database();
$errors = [];
$nama = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim((string)($_POST["nama"] ?? ""));
    if (!csrf_valid()) {
        $errors["_form"] = "Sesi tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        $errors = kategori_validasi($nama);
        if (!$errors) {
            try {
                $db->insertKategori($nama);
                flash("Berhasil: kategori disimpan.");
                redirect("kategori/index");
            } catch (mysqli_sql_exception $ex) {
                error_log($ex->getMessage());
                $errors["nama"] = "Nama kategori sudah dipakai.";
            }
        }
    }
}
?>
<h2>Tambah Kategori</h2>
<?php if (!empty($errors["_form"])): ?><p class="flash err"><?= e($errors["_form"]) ?></p><?php endif; ?>
<?php kategori_build_form("Simpan", $nama, $errors)->displayForm(); ?>

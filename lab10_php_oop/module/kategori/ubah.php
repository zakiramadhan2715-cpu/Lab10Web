<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$kategori = $id > 0 ? $db->getKategori($id) : null;

if (!$kategori) {
    http_response_code(404);
    echo "<h2>Kategori tidak ditemukan</h2>";
    echo '<p><a href="' . e(url("kategori/index")) . '">Kembali ke daftar</a></p>';
    return;
}

$errors = [];
$nama = $kategori["nama"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim((string)($_POST["nama"] ?? ""));
    if (!csrf_valid()) {
        $errors["_form"] = "Sesi tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        $errors = kategori_validasi($nama);
        if (!$errors) {
            try {
                $db->updateKategori($id, $nama);
                flash("Berhasil: kategori diperbarui.");
                redirect("kategori/index");
            } catch (mysqli_sql_exception $ex) {
                error_log($ex->getMessage());
                $errors["nama"] = "Nama kategori sudah dipakai.";
            }
        }
    }
}
?>
<h2>Ubah Kategori</h2>
<?php if (!empty($errors["_form"])): ?><p class="flash err"><?= e($errors["_form"]) ?></p><?php endif; ?>
<?php kategori_build_form("Simpan Perubahan", $nama, $errors)->displayForm(); ?>

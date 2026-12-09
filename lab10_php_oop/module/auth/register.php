<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
if (Auth::check()) redirect("dashboard/index");

$pesan = "";
$ok = false;
$nama = $email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim((string)($_POST["nama"] ?? ""));
    $email      = trim((string)($_POST["email"] ?? ""));
    $password   = (string)($_POST["password"] ?? "");
    $konfirmasi = (string)($_POST["konfirmasi"] ?? "");

    if (!csrf_valid()) {
        $pesan = "Sesi tidak valid. Muat ulang halaman lalu coba lagi.";
    } elseif ($nama === "" || mb_strlen($nama) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    flash("Registrasi berhasil. Silakan login.");
                    redirect("auth/login");
                }
                $pesan = "Registrasi gagal.";
            }
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            // Balapan: email yang sama terdaftar di antara pengecekan dan insert (UNIQUE)
            $pesan = ((int)$ex->getCode() === 1062)
                ? "Email sudah terdaftar."
                : "Terjadi kesalahan pada proses registrasi.";
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

$form = new Form("", "Daftar");
$form->addField("csrf", "", "hidden", [], ["default" => csrf_token()]);
$form->addField("nama", "Nama", "text", [], ["required" => true, "default" => $nama]);
$form->addField("email", "Email", "text", [], ["required" => true, "default" => $email]);
$form->addField("password", "Password", "password", [], ["required" => true]);
$form->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true]);
// Catatan: tidak ada field role; role selalu 'user' (diatur di Database::registerUser).
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?><p class="flash err"><?= e($pesan) ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= e(url("auth/login")) ?>">Sudah punya akun? Login</a></p>

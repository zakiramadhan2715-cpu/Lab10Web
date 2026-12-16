<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
if (Auth::check()) redirect("dashboard/index");

$pesan = "";
$tipe  = "err";
$email = "";

// Pesan setelah logout (dikirim lewat parameter URL)
if ($_SERVER["REQUEST_METHOD"] !== "POST" && ($_GET["logout"] ?? "") === "1") {
    $pesan = "Anda telah logout.";
    $tipe  = "ok";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim((string)($_POST["email"] ?? ""));
    $password = (string)($_POST["password"] ?? "");

    if (!csrf_valid()) {
        $pesan = "Sesi tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        try {
            $db   = new Database();
            $user = $db->findUserByEmail($email);

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true); // cegah session fixation
                // Jangan simpan password / password_hash ke session
                $_SESSION["user"] = [
                    "id"    => (int)$user["id"],
                    "nama"  => $user["nama"],
                    "email" => $user["email"],
                    "role"  => $user["role"],
                ];
                redirect("dashboard/index");
            }
            $pesan = "Email atau password tidak sesuai."; // pesan umum
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = "Terjadi kesalahan saat login.";
        }
    }
}

$form = new Form("", "Login");
$form->addField("csrf", "", "hidden", [], ["default" => csrf_token()]);
$form->addField("email", "Email", "text", [], ["required" => true, "default" => $email]);
$form->addField("password", "Password", "password", [], ["required" => true]);
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?><p class="flash <?= e($tipe) ?>"><?= e($pesan) ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= e(url("auth/register")) ?>">Belum punya akun? Registrasi</a></p>
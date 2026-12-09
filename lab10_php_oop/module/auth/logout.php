<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
// Logout mengubah state: hanya lewat POST + token CSRF
if ($_SERVER["REQUEST_METHOD"] !== "POST") redirect(Auth::check() ? "dashboard/index" : "auth/login");

if (!csrf_valid()) {
    flash("Gagal: sesi tidak valid.", "err");
    redirect("dashboard/index");
}

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "", time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Pesan dibawa lewat parameter URL (tidak bergantung pada session yang baru dihapus)
redirect("auth/login?logout=1");
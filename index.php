<?php
/**
 * Front controller + router (whitelist).
 * Praktikum 10 (modular) + Praktikum 11 (autentikasi, session, hak akses)
 * + Praktikum 12 (halaman demo API; endpoint JSON ada di api/artikel.php).
 */
ob_start(); // output ditahan agar redirect()/header() tetap bisa dipanggil dari modul

// Session dimulai paling awal, sebelum template menghasilkan output
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

/* ---------- Fungsi bantu (dipakai modul & template) ---------- */

// Folder project terhadap root web, mis. "/lab10_php_oop" (kosong jika di root domain)
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/"));

function url($path = "")
{
    return BASE_URL . "/" . ltrim($path, "/");
}

function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

function redirect($path)
{
    while (ob_get_level() > 0) ob_end_clean();
    header("Location: " . url($path));
    exit;
}

function flash($pesan, $tipe = "ok")
{
    $_SESSION["flash"] = ["msg" => $pesan, "type" => $tipe];
}

function csrf_token()
{
    if (empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(32));
    return $_SESSION["csrf"];
}

function csrf_valid()
{
    $t = $_POST["csrf"] ?? "";
    return is_string($t) && !empty($_SESSION["csrf"]) && hash_equals($_SESSION["csrf"], $t);
}

/* ---------- Membaca path dari URL ---------- */

$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") { // cadangan jika PATH_INFO tidak tersedia
    $uri = rawurldecode(parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH) ?: "/");
    if (BASE_URL !== "" && strpos($uri, BASE_URL) === 0) $uri = substr($uri, strlen(BASE_URL));
    $path = preg_replace('#^/index\.php#', "", $uri);
}

$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeKey = count($segments) > 2 ? "" : $module . "/" . $page; // lebih dari 2 segmen -> 404

/* ---------- Whitelist route: jangan bentuk path file dari input URL ---------- */

$routes = [
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php", // Praktikum 12 (publik)
    "kategori/index"   => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah"  => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"    => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"   => __DIR__ . "/module/kategori/hapus.php",
    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
];

// Wajib login
$protectedRoutes = [
    "dashboard/index", "dashboard/profil",
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "auth/logout",
];

// Wajib role admin (user biasa mendapat 403)
$adminRoutes = [
    "kategori/index", "kategori/tambah", "kategori/ubah", "kategori/hapus",
];

// Pemeriksaan akses dilakukan di server, sebelum template menghasilkan output
if (isset($routes[$routeKey])) {
    if (in_array($routeKey, $adminRoutes, true)) {
        Auth::requireRole("admin");
    } elseif (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();
    }
}

include __DIR__ . "/template/header.php";

// Pesan flash (sekali tampil)
if (!empty($_SESSION["flash"])) {
    $f = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    echo '<p class="flash ' . ($f["type"] === "err" ? "err" : "ok") . '">' . e($f["msg"]) . '</p>';
}

if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo "<h2>500 - Terjadi kesalahan pada server</h2>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();

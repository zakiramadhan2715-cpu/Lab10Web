<?php
ob_start();            // agar header()/redirect tetap bisa dipakai setelah template dimuat
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

// Folder aplikasi, mis. "/lab10_php_oop" (kosong jika di root domain)
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

/* ---------- fungsi bantu ---------- */
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

function url($path = "")
{
    return BASE_URL . "/" . ltrim($path, "/");
}

function redirect($path)
{
    while (ob_get_level() > 0) ob_end_clean();
    header("Location: " . url($path));
    exit;
}

function flash($msg, $type = "ok")
{
    $_SESSION["flash"] = ["msg" => $msg, "type" => $type];
}

function flash_get()
{
    $f = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $f;
}

function csrf_token()
{
    if (empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(32));
    return $_SESSION["csrf"];
}

function csrf_valid()
{
    return isset($_POST["csrf"], $_SESSION["csrf"])
        && hash_equals($_SESSION["csrf"], (string)$_POST["csrf"]);
}

/* ---------- routing ---------- */
$path = $_SERVER["PATH_INFO"] ?? null;
if ($path === null) {
    // Cadangan jika PATH_INFO tidak tersedia
    $uri  = (string)parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    $path = (string)substr($uri, strlen(BASE_URL));
    $path = preg_replace('#^/index\.php#', '', $path);
}

$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

// Whitelist route: hanya file di sini yang boleh dimuat
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if ($f = flash_get()) {
    echo '<p class="flash ' . ($f["type"] === "ok" ? "ok" : "err") . '">' . e($f["msg"]) . '</p>';
}

if (count($segments) <= 2 && isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo "<h2>Terjadi kesalahan</h2><p>Periksa koneksi database dan konfigurasi.</p>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>

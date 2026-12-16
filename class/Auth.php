<?php
/**
 * Class Auth - pemeriksaan status login dan role.
 * Mengasumsikan session sudah dimulai oleh index.php dan helper redirect() tersedia.
 */
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            redirect("auth/login"); // memakai BASE_URL, tidak di-hardcode
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            while (ob_get_level() > 0) ob_end_clean();
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>

<?php
/**
 * Class Auth - pemeriksaan status login dan role (Praktikum 11).
 * Mengasumsikan session_start() sudah dipanggil di index.php
 * dan class/helpers.php (redirect, flash_set) sudah dimuat.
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
            flash_set("error", "Silakan login terlebih dahulu.");
            redirect("auth/login");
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

<?php
// Dilempar saat pengguna login tetapi tidak punya role yang diminta.
// Ditangkap oleh index.php agar halaman 403 tetap memakai template.
class AccessDeniedException extends RuntimeException
{
}

// Memusatkan pemeriksaan status login dan role.
// Mengasumsikan session sudah dimulai oleh index.php.
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]["id"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function isAdmin()
    {
        return self::check() && ($_SESSION["user"]["role"] ?? "") === "admin";
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            setFlash("gagal", "Silakan login terlebih dahulu.");
            redirect("auth/login");
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            throw new AccessDeniedException("Role $role diperlukan.");
        }
    }
}

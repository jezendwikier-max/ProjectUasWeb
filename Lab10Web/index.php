<?php
// index.php - front controller, router, dan penjaga akses.
ob_start();

// "/lab10_php_oop" di XAMPP, "" jika project berada di root.
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// Nama session sendiri agar tidak bentrok dengan project lain di localhost (mis. Lab9Web).
session_name('lab10_sid');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();   // wajib sebelum ada output apa pun

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/class/Auth.php';

$path     = trim($_SERVER['PATH_INFO'] ?? '', '/');
$segments = array_values(array_filter(explode('/', $path), 'strlen'));
$module   = $segments[0] ?? 'artikel';
$page     = $segments[1] ?? 'index';
$routeKey = $module . '/' . $page;
define('CURRENT_ROUTE', $routeKey);

// Whitelist route: hanya file di daftar ini yang boleh dimuat.
$routes = [
    'auth/register'   => __DIR__ . '/module/auth/register.php',
    'auth/login'      => __DIR__ . '/module/auth/login.php',
    'auth/logout'     => __DIR__ . '/module/auth/logout.php',
    'dashboard/index' => __DIR__ . '/module/dashboard/index.php',
    'profil/index'    => __DIR__ . '/module/profil/index.php',
    'admin/kelola'    => __DIR__ . '/module/admin/kelola.php',
    'artikel/api-demo'=> __DIR__ . '/module/artikel/api-demo.php',
];
foreach (['artikel', 'kategori', 'user'] as $m) {
    foreach (['index', 'tambah', 'ubah', 'hapus'] as $p) {
        $routes["$m/$p"] = __DIR__ . "/module/$m/$p.php";
    }
}

// Route yang wajib login.
$protectedRoutes = [
    'dashboard/index', 'profil/index', 'kategori/index',
];
// Route khusus role admin (otomatis juga wajib login).
$adminRoutes = [
    'admin/kelola',
    'user/index', 'user/tambah', 'user/ubah', 'user/hapus',
    'artikel/tambah', 'artikel/ubah', 'artikel/hapus',
    'kategori/tambah', 'kategori/ubah', 'kategori/hapus',
];

// Modul dijalankan di dalam buffer SEBELUM template dicetak,
// sehingga header() / redirect() di dalam modul tetap bekerja.
ob_start();
try {
    if (count($segments) > 2 || !isset($routes[$routeKey])) {
        http_response_code(404);
        require __DIR__ . '/template/404.php';
    } else {
        if (in_array($routeKey, $protectedRoutes, true)) {
            Auth::requireLogin();
        }
        if (in_array($routeKey, $adminRoutes, true)) {
            Auth::requireRole('admin');
        }
        $db = new Database();
        require $routes[$routeKey];
    }
} catch (AccessDeniedException $ex) {
    ob_clean();
    http_response_code(403);
    require __DIR__ . '/template/403.php';
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    ob_clean();
    http_response_code(500);
    echo '<h2>Terjadi kesalahan</h2><p>Periksa MySQL, config.php, dan error log.</p>';
}
$content = ob_get_clean();

require __DIR__ . '/template/header.php';
echo $content;
require __DIR__ . '/template/footer.php';
ob_end_flush();

<?php
/**
 * index.php - Front Controller & Router.
 * Semua request masuk ke sini (lewat .htaccess), lalu router memilih modul/halaman.
 */
ob_start();
// Praktikum 11: session paling awal, sebelum ada output. Cookie dibuat lebih aman.
ini_set("session.use_strict_mode", "1");
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

require_once __DIR__ . "/class/helpers.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// URL dasar aplikasi, mis. "/lab10_php_oop/" (otomatis dari lokasi index.php)
define("BASE_URL", rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\") . "/");

// 1. Ambil path dari PATH_INFO (fallback ke REQUEST_URI)
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    $uri  = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    $base = rtrim(BASE_URL, "/");
    if ($base !== "" && strpos($uri, $base) === 0) $uri = substr($uri, strlen($base));
    $path = preg_replace('#^/index\.php#', "", $uri);
}
if (trim($path, "/") === "") $path = "/artikel/index";   // halaman default

// 2. Pecah menjadi segmen modul dan halaman
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

// 3. Whitelist route: hanya route terdaftar yang boleh dimuat
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",

    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",

    "user/index"      => __DIR__ . "/module/user/index.php",
    "user/tambah"     => __DIR__ . "/module/user/tambah.php",
    "user/ubah"       => __DIR__ . "/module/user/ubah.php",
    "user/hapus"      => __DIR__ . "/module/user/hapus.php",

    // Praktikum 11: autentikasi, dashboard, dan admin
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil"=> __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",

    // Praktikum 12: halaman demo REST API (Fetch/AJAX). Endpoint API ada di folder api/
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
];

// Route yang wajib login (diperiksa di sisi server)
$protectedRoutes = [
    "dashboard/index", "dashboard/profil",
    "artikel/tambah", "artikel/ubah",
    "kategori/tambah", "kategori/ubah", "kategori/hapus",
];

// Route khusus role admin (pengelolaan pengguna)
$adminRoutes = [
    "admin/kelola",
    "artikel/hapus",   // Praktikum 13: samakan dengan DELETE pada API
    "user/index", "user/tambah", "user/ubah", "user/hapus",
];
$routeKey = $module . "/" . $page;
$valid    = isset($routes[$routeKey]) && count($segments) <= 2;

// 3b. Proteksi route (sebelum ada output apa pun)
if ($valid && in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");      // otomatis memanggil requireLogin()
} elseif ($valid && in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// 4. Render: header -> modul -> footer
include __DIR__ . "/template/header.php";
if ($valid) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo '<div class="alert alert-error">Terjadi kesalahan pada server. '
           . 'Periksa koneksi database dan error log.</div>';
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . e(BASE_URL) . 'artikel/index">Kembali ke Daftar Artikel</a></p>';
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
?>

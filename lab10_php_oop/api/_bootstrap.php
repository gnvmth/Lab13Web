<?php
/**
 * api/_bootstrap.php - fungsi bersama untuk semua endpoint API (Praktikum 12).
 * File ini hanya berisi inisialisasi dan fungsi bantu; tidak menghasilkan output.
 *
 * Endpoint API adalah file PHP mandiri (tidak lewat router/template HTML) sehingga
 * respons berupa JSON murni. Class Database, Auth, dan helpers Praktikum 10-11 dipakai ulang.
 */

// Session diatur sama seperti index.php agar cookie PHPSESSID dari login dikenali endpoint.
ini_set("session.use_strict_mode", "1");
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . "/../class/helpers.php";   // csrf_token()
require_once __DIR__ . "/../class/Database.php";  // koneksi memuat config.php sendiri
require_once __DIR__ . "/../class/Auth.php";      // Auth::check(), Auth::user()

// Semua respons API: JSON UTF-8, tidak di-cache, tidak boleh di-sniff browser.
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");
header("X-Content-Type-Options: nosniff");

/** Kirim respons JSON lalu hentikan skrip. */
function api_send($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Respons gagal: {"success":false,"message":"...", "errors":{...}}. */
function api_fail($status, $message, array $errors = [])
{
    $body = ["success" => false, "message" => $message];
    if ($errors) $body["errors"] = $errors;
    api_send($status, $body);
}

/** Pastikan HTTP method termasuk yang didukung; jika tidak -> 405 + header Allow. */
function api_allow_methods(array $methods)
{
    $m = $_SERVER["REQUEST_METHOD"] ?? "";
    if (!in_array($m, $methods, true)) {
        header("Allow: " . implode(", ", $methods));
        api_fail(405, "Method tidak diizinkan");
    }
    return $m;
}

/** 401 (JSON, bukan redirect HTML) bila belum login. */
function api_require_login()
{
    if (!Auth::check()) {
        api_fail(401, "Silakan login terlebih dahulu");
    }
}

/** 403 bila role pengguna tidak sesuai. Memanggil api_require_login() lebih dulu. */
function api_require_role($role)
{
    api_require_login();
    if ((Auth::user()["role"] ?? "") !== $role) {
        api_fail(403, "Anda tidak memiliki hak akses");
    }
}

/**
 * Perlindungan CSRF untuk request tulis berbasis cookie session.
 * Browser wajib mengirim header X-CSRF-Token yang sama dengan token di session.
 * Token hanya bisa dibaca halaman satu origin (tidak ada header CORS), sehingga
 * situs lain tidak dapat memalsukan request atas nama pengguna.
 */
function api_require_csrf()
{
    $sent = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";
    $real = $_SESSION["csrf"] ?? "";
    if (!is_string($sent) || $sent === "" || $real === "" || !hash_equals($real, $sent)) {
        api_fail(403, "Token CSRF tidak valid");
    }
}

/** Baca body JSON mentah (php://input). Body kosong/rusak -> 400. */
function api_json_body()
{
    $raw = file_get_contents("php://input");
    $data = json_decode((string)$raw, true);
    if (!is_array($data)) {
        api_fail(400, "Body request harus berupa JSON object yang valid");
    }
    return $data;
}

/**
 * Ambil ?id= dari query string.
 * Mengembalikan int >= 1, atau null bila parameter tidak ada; 400 bila tidak valid.
 */
function api_query_id()
{
    if (!isset($_GET["id"])) return null;
    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($id === false) {
        api_fail(400, "ID tidak valid");
    }
    return $id;
}

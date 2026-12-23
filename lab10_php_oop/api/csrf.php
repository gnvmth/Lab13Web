<?php
/**
 * api/csrf.php - memberi token CSRF kepada pengguna yang sudah login.
 * Dipakai alat uji seperti Postman/Thunder Client (halaman web sudah menerima token dari PHP).
 * Tanpa header CORS, halaman dari origin lain tidak dapat membaca respons ini.
 */
require_once __DIR__ . "/_bootstrap.php";

api_allow_methods(["GET"]);
api_require_login();
api_send(200, ["success" => true, "csrf_token" => csrf_token()]);

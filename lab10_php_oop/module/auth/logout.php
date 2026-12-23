<?php
// module/auth/logout.php - Hanya POST + token CSRF (mengubah state)
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_verify()) {
    redirect(Auth::check() ? "dashboard/index" : "auth/login");
}

$_SESSION = [];                                   // 1. kosongkan data session

if (ini_get("session.use_cookies")) {             // 2. hapus cookie session di browser
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "", time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();                                // 3. hancurkan session di server
redirect("auth/login");                           // 4. kembali ke login

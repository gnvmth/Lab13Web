<?php
/** Fungsi bantu umum: escaping, CSRF, flash message, redirect. */

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

/** Panjang string (aman walau ekstensi mbstring tidak aktif). */
function panjang($s)
{
    return function_exists("mb_strlen") ? mb_strlen($s, "UTF-8") : strlen($s);
}

function csrf_token()
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_verify()
{
    $t = $_POST["csrf_token"] ?? "";
    return is_string($t) && !empty($_SESSION["csrf"]) && hash_equals($_SESSION["csrf"], $t);
}

function flash_set($type, $msg)
{
    $_SESSION["flash"] = ["type" => $type, "msg" => $msg];
}

function flash_get()
{
    $f = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $f;
}

/** Redirect ke route aplikasi, mis. redirect("artikel/index"). */
function redirect($route)
{
    while (ob_get_level() > 0) ob_end_clean();
    header("Location: " . BASE_URL . ltrim($route, "/"));
    exit;
}
?>

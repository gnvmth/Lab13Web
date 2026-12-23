<?php
// module/artikel/hapus.php - Hapus artikel (hanya POST + CSRF)
if ($_SERVER["REQUEST_METHOD"] !== "POST") redirect("artikel/index");
if (!csrf_verify()) {
    flash_set("error", "Token keamanan tidak valid.");
    redirect("artikel/index");
}
$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
if ($id) {
    $db = new Database();
    $db->delete("artikel", ["id" => $id]);
    flash_set("success", "Artikel berhasil dihapus.");
}
redirect("artikel/index");

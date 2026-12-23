<?php
// module/kategori/hapus.php (POST + CSRF)
if ($_SERVER["REQUEST_METHOD"] !== "POST") redirect("kategori/index");
if (!csrf_verify()) { flash_set("error", "Token keamanan tidak valid."); redirect("kategori/index"); }
$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
if ($id) {
    (new Database())->delete("kategori", ["id" => $id]);
    flash_set("success", "Kategori berhasil dihapus.");
}
redirect("kategori/index");

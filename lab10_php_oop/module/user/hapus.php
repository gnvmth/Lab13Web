<?php
// module/user/hapus.php (POST + CSRF)
if ($_SERVER["REQUEST_METHOD"] !== "POST") redirect("user/index");
if (!csrf_verify()) { flash_set("error", "Token keamanan tidak valid."); redirect("user/index"); }
$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
if ($id && $id === (int)(Auth::user()["id"] ?? 0)) {
    flash_set("error", "Anda tidak dapat menghapus akun yang sedang dipakai.");
    redirect("user/index");
}
if ($id) {
    (new Database())->deleteUser($id);
    flash_set("success", "Pengguna berhasil dihapus.");
}
redirect("user/index");

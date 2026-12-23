<?php
// module/user/ubah.php (?id=...)
require_once __DIR__ . "/_form.php";
$db = new Database();
$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$u = $id ? $db->find("users", $id) : null;
if (!$u) { http_response_code(404); echo "<h2>404 - Pengguna tidak ditemukan</h2>"; return; }
$values = ["nama" => $u["nama"], "email" => $u["email"]]; $errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ["nama" => trim((string)($_POST["nama"] ?? "")), "email" => trim((string)($_POST["email"] ?? ""))];
    $errors = prosesUser($db, $id);
    if (!$errors) { flash_set("success", "Pengguna berhasil diperbarui."); redirect("user/index"); }
}
?>
<h2>Ubah Pengguna</h2>
<?php buatFormUser($values, $errors, "Perbarui Pengguna")->displayForm(); ?>

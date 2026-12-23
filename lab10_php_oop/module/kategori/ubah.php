<?php
// module/kategori/ubah.php (?id=...)
require_once __DIR__ . "/_form.php";
$db = new Database();
$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$kat = $id ? $db->find("kategori", $id) : null;
if (!$kat) { http_response_code(404); echo "<h2>404 - Kategori tidak ditemukan</h2>"; return; }
$values = ["nama" => $kat["nama"]]; $errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ["nama" => trim((string)($_POST["nama"] ?? ""))];
    $errors = prosesKategori($db, $id);
    if (!$errors) { flash_set("success", "Kategori berhasil diperbarui."); redirect("kategori/index"); }
}
?>
<h2>Ubah Kategori</h2>
<?php buatFormKategori($values, $errors, "Perbarui Kategori")->displayForm(); ?>

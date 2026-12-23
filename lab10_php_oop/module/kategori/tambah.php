<?php
// module/kategori/tambah.php
require_once __DIR__ . "/_form.php";
$db = new Database();
$values = []; $errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ["nama" => trim((string)($_POST["nama"] ?? ""))];
    $errors = prosesKategori($db);
    if (!$errors) { flash_set("success", "Kategori berhasil ditambahkan."); redirect("kategori/index"); }
}
?>
<h2>Tambah Kategori</h2>
<?php buatFormKategori($values, $errors, "Simpan Kategori")->displayForm(); ?>

<?php
// module/user/tambah.php
require_once __DIR__ . "/_form.php";
$db = new Database();
$values = []; $errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ["nama" => trim((string)($_POST["nama"] ?? "")), "email" => trim((string)($_POST["email"] ?? ""))];
    $errors = prosesUser($db);
    if (!$errors) { flash_set("success", "Pengguna berhasil ditambahkan."); redirect("user/index"); }
}
?>
<h2>Tambah Pengguna</h2>
<?php buatFormUser($values, $errors, "Simpan Pengguna", true)->displayForm(); ?>

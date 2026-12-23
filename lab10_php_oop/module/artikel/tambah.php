<?php
// module/artikel/tambah.php - Tambah artikel
require_once __DIR__ . "/_form.php";
$db = new Database();
$kategori = $db->get("kategori", [], "nama ASC");
$values = ["status" => "draft"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ambilInputArtikel();
    if (!csrf_verify()) {
        $errors["judul"] = "Token keamanan tidak valid. Muat ulang halaman.";
    } else {
        $errors = validasiArtikel($values, array_column($kategori, "id"));
    }
    if (!$errors) {
        $db->insert("artikel", [
            "judul"       => $values["judul"],
            "kategori_id" => (int)$values["kategori_id"],
            "status"      => $values["status"],
            "tag"         => implode(",", $values["tag"]),
            "isi"         => $values["isi"],
        ]);
        flash_set("success", "Artikel berhasil ditambahkan.");
        redirect("artikel/index");
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($errors): ?><div class="alert alert-error">Periksa kembali isian Anda.</div><?php endif; ?>
<?php buatFormArtikel($kategori, $values, $errors, "Simpan Artikel")->displayForm(); ?>

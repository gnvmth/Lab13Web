<?php
// module/artikel/ubah.php - Ubah artikel (?id=...)
require_once __DIR__ . "/_form.php";
$db = new Database();
$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$artikel = $id ? $db->find("artikel", $id) : null;

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}

$kategori = $db->get("kategori", [], "nama ASC");
$values = [
    "judul"       => $artikel["judul"],
    "kategori_id" => (string)$artikel["kategori_id"],
    "status"      => $artikel["status"],
    "tag"         => $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]),
    "isi"         => $artikel["isi"],
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ambilInputArtikel();
    if (!csrf_verify()) {
        $errors["judul"] = "Token keamanan tidak valid. Muat ulang halaman.";
    } else {
        $errors = validasiArtikel($values, array_column($kategori, "id"));
    }
    if (!$errors) {
        $db->update("artikel", [
            "judul"       => $values["judul"],
            "kategori_id" => (int)$values["kategori_id"],
            "status"      => $values["status"],
            "tag"         => implode(",", $values["tag"]),
            "isi"         => $values["isi"],
        ], ["id" => (int)$id]);
        flash_set("success", "Artikel berhasil diperbarui.");
        redirect("artikel/index");
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if ($errors): ?><div class="alert alert-error">Periksa kembali isian Anda.</div><?php endif; ?>
<?php buatFormArtikel($kategori, $values, $errors, "Perbarui Artikel")->displayForm(); ?>

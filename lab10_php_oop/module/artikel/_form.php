<?php
/** Fungsi bersama untuk form tambah/ubah artikel (bukan route; tidak ada di whitelist). */

const ARTIKEL_STATUS = ["draft" => "Draft", "publish" => "Publish"];
const ARTIKEL_TAG    = ["PHP" => "PHP", "OOP" => "OOP", "Database" => "Database", "Web" => "Web"];

function ambilInputArtikel()
{
    $tag = $_POST["tag"] ?? [];
    if (!is_array($tag)) $tag = [];
    return [
        "judul"       => trim((string)($_POST["judul"] ?? "")),
        "kategori_id" => trim((string)($_POST["kategori_id"] ?? "")),
        "status"      => (string)($_POST["status"] ?? ""),
        "tag"         => array_values(array_intersect(array_map('strval', $tag), array_keys(ARTIKEL_TAG))),
        "isi"         => trim((string)($_POST["isi"] ?? "")),
    ];
}

function validasiArtikel(array $in, array $idKategoriValid)
{
    $err = [];
    if ($in["judul"] === "")                     $err["judul"] = "Judul wajib diisi.";
    elseif (panjang($in["judul"]) > 150)       $err["judul"] = "Judul maksimal 150 karakter.";
    if (!in_array($in["kategori_id"], array_map('strval', $idKategoriValid), true))
                                                 $err["kategori_id"] = "Pilih kategori yang valid.";
    if (!isset(ARTIKEL_STATUS[$in["status"]]))   $err["status"] = "Pilih status artikel.";
    if ($in["isi"] === "")                       $err["isi"] = "Isi artikel wajib diisi.";
    return $err;
}

function buatFormArtikel(array $kategori, array $values, array $errors, $submitLabel)
{
    $opsiKategori = ["" => "-- Pilih kategori --"];
    foreach ($kategori as $k) $opsiKategori[$k["id"]] = $k["nama"];

    $form = new Form("", $submitLabel);
    $form->addHidden("csrf_token", csrf_token());
    $form->addField("judul", "Judul", "text", [], ["required" => true, "maxlength" => 150]);
    $form->addField("kategori_id", "Kategori", "select", $opsiKategori, ["required" => true]);
    $form->addField("status", "Status", "radio", ARTIKEL_STATUS, ["required" => true, "default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", ARTIKEL_TAG);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true, "rows" => 6]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}
?>

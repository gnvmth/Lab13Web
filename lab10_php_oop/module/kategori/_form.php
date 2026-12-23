<?php
function buatFormKategori(array $values, array $errors, $submitLabel)
{
    $form = new Form("", $submitLabel);
    $form->addHidden("csrf_token", csrf_token());
    $form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "maxlength" => 80]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

/** Simpan (insert/update) kategori dari POST. Mengembalikan array error (kosong = sukses). */
function prosesKategori(Database $db, $id = null)
{
    $nama = trim((string)($_POST["nama"] ?? ""));
    if (!csrf_verify())     return ["nama" => "Token keamanan tidak valid."];
    if ($nama === "")       return ["nama" => "Nama kategori wajib diisi."];
    if (panjang($nama) > 80) return ["nama" => "Maksimal 80 karakter."];
    try {
        if ($id === null) $db->insert("kategori", ["nama" => $nama]);
        else              $db->update("kategori", ["nama" => $nama], ["id" => (int)$id]);
    } catch (mysqli_sql_exception $ex) {
        if ((int)$ex->getCode() === 1062) return ["nama" => "Nama kategori sudah ada."];
        throw $ex;
    }
    return [];
}
?>

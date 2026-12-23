<?php
// Latihan 2 - Pengembangan Form (text, password, radio, select, checkbox, textarea, date)
require_once __DIR__ . '/class/Form.php';

$form = new Form("form_terima.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Jakarta, Indonesia"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Form Mahasiswa</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body style="padding:20px">
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>

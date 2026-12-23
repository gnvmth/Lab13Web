<?php
// Latihan 2 - Halaman penerima POST (data ditampilkan kembali dengan escaping HTML)
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}
$hobi = $_POST["hobi"] ?? [];
if (!is_array($hobi)) $hobi = [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Data Diterima</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body style="padding:20px">
<h2>Data yang Diterima</h2>
<table class="data" style="width:560px">
<tr><th>Field</th><th>Nilai</th></tr>
<tr><td>Nama</td><td><?= h($_POST["nama"] ?? "") ?></td></tr>
<tr><td>Email</td><td><?= h($_POST["email"] ?? "") ?></td></tr>
<tr><td>Password</td><td><i>(tidak ditampilkan; <?= strlen($_POST["pass"] ?? "") ?> karakter)</i></td></tr>
<tr><td>Tanggal Lahir</td><td><?= h($_POST["tgl_lahir"] ?? "") ?></td></tr>
<tr><td>Jenis Kelamin</td><td><?= h($_POST["jenis_kelamin"] ?? "-") ?></td></tr>
<tr><td>Agama</td><td><?= h($_POST["agama"] ?? "") ?></td></tr>
<tr><td>Hobi (checkbox)</td><td><?= h(implode(", ", $hobi)) ?: "-" ?></td></tr>
<tr><td>Alamat</td><td><?= nl2br(h($_POST["alamat"] ?? "")) ?></td></tr>
</table>
<p><a href="form_input.php">&laquo; Kembali ke form</a></p>
</body>
</html>

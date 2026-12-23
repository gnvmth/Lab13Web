<?php
// Bagian 6 - Integrasi Class Form dan Database (+ Latihan 3: baca, insert, delete)
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";
$ok = false;
try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus_id"])) {                       // hapus user
            $db->deleteUser((int)$_POST["hapus_id"]);
            $pesan = "Data berhasil dihapus."; $ok = true;
        } else {                                               // tambah user
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                try {
                    $pesan = $db->insertUser($nama, $email) ? "Data berhasil disimpan." : "Data gagal disimpan.";
                    $ok = true;
                } catch (mysqli_sql_exception $e) {
                    $pesan = ((int)$e->getCode() === 1062) ? "Data gagal disimpan: email sudah terdaftar."
                                                           : "Data gagal disimpan.";
                    error_log($e->getMessage());
                }
            }
        }
    }
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan saat memproses data.";
    $users = [];
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Tambah Pengguna</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body style="padding:20px">
<h2>Form Input User (OOP)</h2>
<?php if ($pesan !== ""): ?>
<div class="alert <?= $ok ? 'alert-success' : 'alert-error' ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>

<h3>Daftar User</h3>
<table class="data" style="width:560px">
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
<?php foreach ($users as $u): ?>
<tr>
  <td><?= (int)$u["id"] ?></td>
  <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
  <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
  <td><form method="post" class="inline"><input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
      <button class="btn-danger btn-small" type="submit">Hapus</button></form></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>

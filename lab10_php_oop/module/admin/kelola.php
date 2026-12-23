<?php
// module/admin/kelola.php - Khusus admin (diperiksa juga di router lewat $adminRoutes)
Auth::requireRole("admin");
$rows = (new Database())->getAllUsers();
?>
<h2>Kelola Pengguna (Admin)</h2>
<table class="data">
<tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th></tr>
<?php foreach ($rows as $i => $r): ?>
<tr>
  <td><?= $i + 1 ?></td>
  <td><?= e($r["nama"]) ?></td>
  <td><?= e($r["email"]) ?></td>
  <td><?= e($r["role"]) ?></td>
</tr>
<?php endforeach; ?>
</table>
<p><a class="btn" href="<?= e(BASE_URL) ?>user/index">Buka CRUD Pengguna</a></p>

<?php
// module/user/index.php - Daftar pengguna
$db = new Database();
$rows = $db->getAllUsers();
?>
<h2>Daftar Pengguna</h2>
<p><a class="btn" href="<?= e(BASE_URL) ?>user/tambah">+ Tambah Pengguna</a></p>
<table class="data">
<tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
<?php if (!$rows): ?><tr><td colspan="5">Belum ada pengguna.</td></tr><?php endif; ?>
<?php foreach ($rows as $i => $r): ?>
<tr>
  <td><?= $i + 1 ?></td>
  <td><?= e($r["nama"]) ?></td>
  <td><?= e($r["email"]) ?></td>
  <td><?= e($r["role"]) ?></td>
  <td>
    <a class="btn btn-warn btn-small" href="<?= e(BASE_URL) ?>user/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
    <form class="inline" method="post" action="<?= e(BASE_URL) ?>user/hapus"
          onsubmit="return confirm('Hapus pengguna ini?');">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
      <button class="btn-danger btn-small" type="submit">Hapus</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>

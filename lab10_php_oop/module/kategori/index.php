<?php
// module/kategori/index.php - Daftar kategori
$db = new Database();
$rows = $db->get("kategori", [], "id ASC");
?>
<h2>Daftar Kategori</h2>
<p><a class="btn" href="<?= e(BASE_URL) ?>kategori/tambah">+ Tambah Kategori</a></p>
<table class="data">
<tr><th>No</th><th>Nama Kategori</th><th>Aksi</th></tr>
<?php if (!$rows): ?><tr><td colspan="3">Belum ada kategori.</td></tr><?php endif; ?>
<?php foreach ($rows as $i => $r): ?>
<tr>
  <td><?= $i + 1 ?></td>
  <td><?= e($r["nama"]) ?></td>
  <td>
    <a class="btn btn-warn btn-small" href="<?= e(BASE_URL) ?>kategori/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
    <form class="inline" method="post" action="<?= e(BASE_URL) ?>kategori/hapus"
          onsubmit="return confirm('Hapus kategori ini?');">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
      <button class="btn-danger btn-small" type="submit">Hapus</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>

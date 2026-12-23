<?php
// module/artikel/index.php - Daftar artikel dengan pagination + pencarian AJAX (Praktikum 13)
$login = Auth::check();
$admin = $login && (Auth::user()["role"] ?? "") === "admin";
?>
<h2>Daftar Artikel</h2>
<?php if ($login): ?>
<p><a class="btn" href="<?= e(BASE_URL) ?>artikel/tambah">+ Tambah Artikel</a></p>
<?php endif; ?>
<p><label for="keyword">Cari artikel</label>
<input type="text" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off"></p>
<p id="status" aria-live="polite"></p>
<div style="overflow-x:auto">
<table class="data">
<thead><tr><th>No</th><th>Judul</th><th>Cuplikan</th><th>Kategori</th><th>Status</th><th>Tag</th>
<?php if ($login): ?><th>Aksi</th><?php endif; ?></tr></thead>
<tbody id="article-list"></tbody>
</table>
</div>
<div id="pagination" role="navigation" aria-label="Navigasi halaman" style="display:block;margin-top:12px"></div>
<div id="list-config" hidden
     data-base="<?= e(BASE_URL) ?>"
     data-login="<?= $login ? "1" : "0" ?>"
     data-admin="<?= $admin ? "1" : "0" ?>"
     data-csrf="<?= $login ? e(csrf_token()) : "" ?>"></div>
<script src="<?= e(BASE_URL) ?>assets/js/artikel-list.js" defer></script>

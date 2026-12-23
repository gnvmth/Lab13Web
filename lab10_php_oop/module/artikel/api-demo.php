<?php
// module/artikel/api-demo.php - Halaman demo REST API (Praktikum 12)
// Daftar artikel dimuat lewat Fetch dari api/artikel.php. Menambah/mengubah/menghapus
// tanpa reload halaman. Endpoint tetap memeriksa login, CSRF, dan role di sisi server.
$login = Auth::check();
$role  = Auth::user()["role"] ?? "";
?>
<h2>Daftar Artikel dari API</h2>

<div id="api-config"
     data-api-url="<?= e(BASE_URL) ?>api/artikel.php"
     data-csrf="<?= $login ? e(csrf_token()) : "" ?>"
     data-logged-in="<?= $login ? "1" : "0" ?>"
     data-role="<?= e($role) ?>"></div>

<div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>

<h3>Kelola Artikel (via API)</h3>
<?php if (!$login): ?>
<div class="alert alert-error">
  Anda belum login. Daftar artikel tetap dapat dibaca, tetapi menambah, mengubah, dan menghapus
  ditolak API dengan status 401.
  <a href="<?= e(BASE_URL) ?>auth/login">Login</a>
</div>
<?php endif; ?>

<form id="form-artikel" class="api-form">
  <input type="hidden" id="artikel-id" value="">
  <p><label for="judul">Judul</label><br>
     <input type="text" id="judul" maxlength="150" required></p>
  <p><label for="isi">Isi</label><br>
     <textarea id="isi" rows="4" required></textarea></p>
  <p><label for="status">Status</label><br>
     <select id="status">
       <option value="draft">Draft</option>
       <option value="publish">Publish</option>
     </select></p>
  <button type="submit" id="btn-simpan">Simpan Artikel</button>
  <button type="button" id="btn-batal" class="btn-warn" hidden>Batal</button>
</form>
<p id="pesan-api" aria-live="polite" hidden></p>

<script src="<?= e(BASE_URL) ?>assets/js/artikel-api.js" defer></script>

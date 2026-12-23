<!-- template/sidebar.php -->
<nav>
<h3>Menu</h3>
<a href="<?= e(BASE_URL) ?>artikel/index"<?= ($module ?? "") === "artikel" && ($page ?? "") !== "api-demo" ? ' class="active"' : '' ?>>Daftar Artikel</a>
<a href="<?= e(BASE_URL) ?>artikel/api-demo"<?= ($page ?? "") === "api-demo" ? ' class="active"' : '' ?>>Demo API</a>
<a href="<?= e(BASE_URL) ?>kategori/index"<?= ($module ?? "") === "kategori" ? ' class="active"' : '' ?>>Kategori</a>
<?php if (Auth::check()): ?>
<a href="<?= e(BASE_URL) ?>dashboard/index"<?= ($module ?? "") === "dashboard" && ($page ?? "") === "index" ? ' class="active"' : '' ?>>Dashboard</a>
<a href="<?= e(BASE_URL) ?>dashboard/profil"<?= ($page ?? "") === "profil" ? ' class="active"' : '' ?>>Profil</a>
<a href="<?= e(BASE_URL) ?>artikel/tambah">Tambah Artikel</a>
<?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
<a href="<?= e(BASE_URL) ?>user/index"<?= ($module ?? "") === "user" ? ' class="active"' : '' ?>>Pengguna</a>
<a href="<?= e(BASE_URL) ?>admin/kelola"<?= ($module ?? "") === "admin" ? ' class="active"' : '' ?>>Kelola (Admin)</a>
<?php endif; ?>
<form method="post" action="<?= e(BASE_URL) ?>auth/logout" style="margin-top:10px">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <button type="submit" class="btn-small">Logout (<?= e(Auth::user()["nama"]) ?>)</button>
</form>
<?php else: ?>
<a href="<?= e(BASE_URL) ?>auth/login"<?= ($page ?? "") === "login" ? ' class="active"' : '' ?>>Login</a>
<a href="<?= e(BASE_URL) ?>auth/register"<?= ($page ?? "") === "register" ? ' class="active"' : '' ?>>Registrasi</a>
<?php endif; ?>
</nav>

<?php
// module/dashboard/index.php - Terproteksi (route ada di $protectedRoutes)
$user = Auth::user();
?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user["nama"]) ?>.</p>
<p>Email: <?= e($user["email"]) ?></p>
<p>Role: <?= e($user["role"]) ?></p>
<form method="post" action="<?= e(BASE_URL) ?>auth/logout">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <button type="submit">Logout</button>
</form>

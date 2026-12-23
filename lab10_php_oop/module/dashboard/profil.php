<?php
// module/dashboard/profil.php - Profil dari data session
$user = Auth::user();
?>
<h2>Profil Saya</h2>
<table class="data">
  <tr><th>Nama</th><td><?= e($user["nama"]) ?></td></tr>
  <tr><th>Email</th><td><?= e($user["email"]) ?></td></tr>
  <tr><th>Role</th><td><?= e($user["role"]) ?></td></tr>
</table>

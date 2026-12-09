<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
$user = Auth::user();
?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user["nama"]) ?>.</p>
<p>Email: <?= e($user["email"]) ?></p>
<p>Role: <?= e($user["role"]) ?></p>
<p><a href="<?= e(url("dashboard/profil")) ?>">Lihat profil</a></p>

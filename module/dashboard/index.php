<?php $user=Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <strong><?= htmlspecialchars($user['nama'],ENT_QUOTES,'UTF-8') ?></strong>.</p>
<p>Email: <?= htmlspecialchars($user['email'],ENT_QUOTES,'UTF-8') ?></p>
<p>Role: <?= htmlspecialchars($user['role'],ENT_QUOTES,'UTF-8') ?></p>
<p><a class="btn" href="/lab10_php_oop/profil/index">Lihat Profil</a> <a href="/lab10_php_oop/auth/logout">Logout</a></p>

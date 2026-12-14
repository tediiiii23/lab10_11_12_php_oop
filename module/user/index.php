<?php
require_once __DIR__.'/../_common.php';echo '<h2>Daftar Pengguna</h2>';flash();echo '<a class="btn" href="/lab10_php_oop/user/tambah">Tambah Pengguna</a><table><tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>';
foreach(db()->getAllUsers() as $r)echo '<tr><td>'.(int)$r['id'].'</td><td>'.esc($r['nama']).'</td><td>'.esc($r['email']).'</td><td><form method="post" action="/lab10_php_oop/user/hapus" onsubmit="return confirm(&quot;Hapus pengguna?&quot;)"><input type="hidden" name="id" value="'.(int)$r['id'].'"><button>Hapus</button></form></td></tr>';echo '</table>';

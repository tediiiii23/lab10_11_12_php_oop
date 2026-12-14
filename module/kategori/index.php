<?php
require_once __DIR__.'/../_common.php';$rows=db()->all('SELECT id,nama FROM kategori ORDER BY id DESC');
echo '<h2>Daftar Kategori</h2>';flash();echo '<p><a class="btn" href="/lab10_php_oop/kategori/tambah">+ Tambah Kategori</a></p><table><thead><tr>';
foreach(array_keys($rows[0]??['id'=>'ID']) as $col)echo '<th>'.esc($col).'</th>';echo '<th>Aksi</th></tr></thead><tbody>';
foreach($rows as $r){echo '<tr>';foreach($r as $v)echo '<td>'.esc($v).'</td>';echo '<td><a href="/lab10_php_oop/kategori/ubah?id='.(int)$r['id'].'">Ubah</a> · <form style="display:inline" method="post" action="/lab10_php_oop/kategori/hapus" onsubmit="return confirm(&quot;Hapus data ini?&quot;)"><input type="hidden" name="id" value="'.(int)$r['id'].'"><button>Hapus</button></form></td></tr>';}
echo '</tbody></table>';

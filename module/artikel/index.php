<?php
require_once __DIR__.'/../_common.php';$rows=db()->all('SELECT a.id,a.judul,k.nama AS kategori,a.status,a.tag,a.isi FROM artikel a LEFT JOIN kategori k ON a.kategori_id=k.id ORDER BY a.id DESC');
echo '<h2>Daftar Artikel</h2>';flash();echo '<p><a class="btn" href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a></p><table><thead><tr>';
foreach(array_keys($rows[0]??['id'=>'ID']) as $col)echo '<th>'.esc($col).'</th>';echo '<th>Aksi</th></tr></thead><tbody>';
foreach($rows as $r){echo '<tr>';foreach($r as $v)echo '<td>'.esc($v).'</td>';echo '<td><a href="/lab10_php_oop/artikel/ubah?id='.(int)$r['id'].'">Ubah</a> · <form style="display:inline" method="post" action="/lab10_php_oop/artikel/hapus" onsubmit="return confirm(&quot;Hapus data ini?&quot;)"><input type="hidden" name="id" value="'.(int)$r['id'].'"><button>Hapus</button></form></td></tr>';}
echo '</tbody></table>';

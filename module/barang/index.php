<?php
require_once __DIR__.'/../_common.php';$rows=db()->all('SELECT id,nama,kategori,harga_beli,harga_jual,stok FROM data_barang ORDER BY id DESC');
echo '<h2>Daftar Barang</h2>';flash();echo '<p><a class="btn" href="/lab10_php_oop/barang/tambah">+ Tambah Barang</a></p><table><thead><tr>';
foreach(array_keys($rows[0]??['id'=>'ID']) as $col)echo '<th>'.esc($col).'</th>';echo '<th>Aksi</th></tr></thead><tbody>';
foreach($rows as $r){echo '<tr>';foreach($r as $v)echo '<td>'.esc($v).'</td>';echo '<td><a href="/lab10_php_oop/barang/ubah?id='.(int)$r['id'].'">Ubah</a> · <form style="display:inline" method="post" action="/lab10_php_oop/barang/hapus" onsubmit="return confirm(&quot;Hapus data ini?&quot;)"><input type="hidden" name="id" value="'.(int)$r['id'].'"><button>Hapus</button></form></td></tr>';}
echo '</tbody></table>';

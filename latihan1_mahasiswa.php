<?php
require_once __DIR__.'/class/Mahasiswa.php';
$a=new Mahasiswa('312510163','Tedi Mulyadi','Teknik Informatika');$b=new Mahasiswa('312510164','Rina','Sistem Informasi');$c=new Mahasiswa('312510165','Dimas','Manajemen Informatika');
$a->ubahProgramStudi('Informatika');
echo '<h1>Latihan 1 — Tiga object Mahasiswa</h1>';
foreach([$a,$b,$c] as $m){echo '<pre>'.htmlspecialchars(print_r($m->tampilkanData(),true)).'</pre>';}
echo '<p>Hanya program studi object pertama yang diubah; object lain tetap.</p>';

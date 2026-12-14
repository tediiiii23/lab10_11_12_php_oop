<?php
require_once __DIR__.'/class/Produk.php';$p=new Produk('PR001','Mouse Wireless',75000,10);$sebelum=$p->tampilkanInfo();$p->ubahHarga(85000);$p->tambahStok(5);$sesudah=$p->tampilkanInfo();
echo '<h1>Pengayaan A — Produk</h1><pre>'.htmlspecialchars(print_r(['sebelum'=>$sebelum,'sesudah'=>$sesudah],true)).'</pre>';

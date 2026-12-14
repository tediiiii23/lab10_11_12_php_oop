<?php
require_once __DIR__.'/../class/Mahasiswa.php';require_once __DIR__.'/../class/Produk.php';
$a=new Mahasiswa('001','A','Teknik Informatika');$b=new Mahasiswa('002','B','Sistem Informasi');$a->ubahProgramStudi('Informatika');
assert($a->tampilkanData()['Program Studi']==='Informatika');assert($b->tampilkanData()['Program Studi']==='Sistem Informasi');
$p=new Produk('A1','Mouse',50000,10);$p->ubahHarga(85000);$p->tambahStok(5);assert($p->tampilkanInfo()['Stok']===15);
echo 'Pengujian object independen dan Produk selesai. Gunakan php -d zend.assertions=1 -d assert.exception=1 tests/test_oop.php'.PHP_EOL;

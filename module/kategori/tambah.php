<?php
require_once __DIR__.'/../_common.php';$old=[];
$errors=[];$v=[];
if($_SERVER['REQUEST_METHOD']==='POST'){$v['nama']=trim((string)($_POST['nama']??''));
if(!validateText($v['nama'],1,120))$errors[]='nama wajib diisi dan tidak boleh terlalu panjang.';
if(!$errors){try{db()->run('INSERT INTO kategori (nama) VALUES (?)','s',[$v['nama']]);redirectTo('kategori','Data kategori berhasil ditambahkan.');}catch(Throwable $e){error_log($e->getMessage());$errors[]='Data gagal disimpan. Periksa duplikasi atau koneksi.';}}
}
echo '<h2>Tambah Kategori</h2>';
foreach($errors as $error)echo '<p class="error">'.esc($error).'</p>';
$form=new Form('', 'Simpan Kategori',array_merge($old,$v));
$form->addField('nama','Nama Kategori','text',[],true);
$form->displayForm();

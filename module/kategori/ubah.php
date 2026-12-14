<?php
require_once __DIR__.'/../_common.php';$id=(int)($_GET['id']??0);$old=db()->one('SELECT * FROM kategori WHERE id=?','i',[$id]);if(!$old){http_response_code(404);echo '<p>Data tidak ditemukan.</p>';return;}
$errors=[];$v=[];
if($_SERVER['REQUEST_METHOD']==='POST'){$v['nama']=trim((string)($_POST['nama']??''));
if(!validateText($v['nama'],1,120))$errors[]='nama wajib diisi dan tidak boleh terlalu panjang.';
if(!$errors){try{db()->run('UPDATE kategori SET nama=? WHERE id=?','si',[$v['nama'],$id]);redirectTo('kategori','Data kategori berhasil diperbarui.');}catch(Throwable $e){error_log($e->getMessage());$errors[]='Data gagal disimpan. Periksa duplikasi atau koneksi.';}}
}
echo '<h2>Ubah Kategori</h2>';
foreach($errors as $error)echo '<p class="error">'.esc($error).'</p>';
$form=new Form('', 'Simpan Kategori',array_merge($old,$v));
$form->addField('nama','Nama Kategori','text',[],true);
$form->displayForm();

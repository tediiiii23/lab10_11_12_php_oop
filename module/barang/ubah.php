<?php
require_once __DIR__.'/../_common.php';$id=(int)($_GET['id']??0);$old=db()->one('SELECT * FROM data_barang WHERE id=?','i',[$id]);if(!$old){http_response_code(404);echo '<p>Data tidak ditemukan.</p>';return;}
$errors=[];$v=[];
if($_SERVER['REQUEST_METHOD']==='POST'){$v['nama']=trim((string)($_POST['nama']??''));$v['kategori']=trim((string)($_POST['kategori']??''));$v['harga_beli']=(int)($_POST['harga_beli']??-1);$v['harga_jual']=(int)($_POST['harga_jual']??-1);$v['stok']=(int)($_POST['stok']??-1);
if(!validateText($v['nama'],1,120))$errors[]='nama wajib diisi dan tidak boleh terlalu panjang.';if($v['harga_beli']<0)$errors[]='Nilai harga_beli tidak valid.';if($v['harga_jual']<0)$errors[]='Nilai harga_jual tidak valid.';if($v['stok']<0)$errors[]='Nilai stok tidak valid.';
if(!$errors){try{db()->run('UPDATE data_barang SET nama=?,kategori=?,harga_beli=?,harga_jual=?,stok=? WHERE id=?','ssiiii',[$v['nama'],$v['kategori'],$v['harga_beli'],$v['harga_jual'],$v['stok'],$id]);redirectTo('barang','Data barang berhasil diperbarui.');}catch(Throwable $e){error_log($e->getMessage());$errors[]='Data gagal disimpan. Periksa duplikasi atau koneksi.';}}
}
echo '<h2>Ubah Barang</h2>';
foreach($errors as $error)echo '<p class="error">'.esc($error).'</p>';
$form=new Form('', 'Simpan Barang',array_merge($old,$v));
$form->addField('nama','Nama Barang','text',[],true);$form->addField('kategori','Kategori','select',['Elektronik'=>'Elektronik','Komputer'=>'Komputer','Lainnya'=>'Lainnya'],true);$form->addField('harga_beli','Harga Beli','number',[],true);$form->addField('harga_jual','Harga Jual','number',[],true);$form->addField('stok','Stok','number',[],true);
$form->displayForm();

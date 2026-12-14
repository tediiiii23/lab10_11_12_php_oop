<?php
require_once __DIR__.'/../_common.php';$id=(int)($_GET['id']??0);$old=db()->one('SELECT * FROM artikel WHERE id=?','i',[$id]);if(!$old){http_response_code(404);echo '<p>Data tidak ditemukan.</p>';return;}
$errors=[];$v=[];
if($_SERVER['REQUEST_METHOD']==='POST'){$v['judul']=trim((string)($_POST['judul']??''));$v['kategori_id']=(int)($_POST['kategori_id']??-1);$v['status']=trim((string)($_POST['status']??''));$v['tag']=trim((string)($_POST['tag']??''));$v['isi']=trim((string)($_POST['isi']??''));
if(!validateText($v['judul'],1,120))$errors[]='judul wajib diisi dan tidak boleh terlalu panjang.';if($v['kategori_id']<1)$errors[]='Nilai kategori_id tidak valid.';if(!in_array($v['status'],['draft','terbit'],true))$errors[]='Status tidak valid.';if(!validateText($v['isi'],1,2000))$errors[]='isi wajib diisi dan tidak boleh terlalu panjang.';
if(!$errors){try{db()->run('UPDATE artikel SET judul=?,kategori_id=?,status=?,tag=?,isi=? WHERE id=?','sisssi',[$v['judul'],$v['kategori_id'],$v['status'],$v['tag'],$v['isi'],$id]);redirectTo('artikel','Data artikel berhasil diperbarui.');}catch(Throwable $e){error_log($e->getMessage());$errors[]='Data gagal disimpan. Periksa duplikasi atau koneksi.';}}
}
echo '<h2>Ubah Artikel</h2>';
foreach($errors as $error)echo '<p class="error">'.esc($error).'</p>';
$form=new Form('', 'Simpan Artikel',array_merge($old,$v));
$choices=[];foreach(db()->all('SELECT id,nama FROM kategori ORDER BY nama') as $row)$choices[$row['id']]=$row['nama'];$form->addField('judul','Judul','text',[],true);$form->addField('kategori_id','Kategori','select',$choices,true);$form->addField('status','Status','select',['draft'=>'Draft','terbit'=>'Terbit'],true,'draft');$form->addField('tag','Tag','text');$form->addField('isi','Isi','textarea',[],true);
$form->displayForm();

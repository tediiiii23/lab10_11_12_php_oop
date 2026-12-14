<?php
require_once __DIR__.'/class/Form.php';
$form=new Form('terima_post.php','Simpan Data',$_POST);
$form->addField('nama','Nama Lengkap','text',[],true);
$form->addField('email','Email','text',[],true);
$form->addField('pass','Password','password',[],true);
$form->addField('tanggal_lahir','Tanggal Lahir','date',[],true);
$form->addField('jenis_kelamin','Jenis Kelamin','radio',['L'=>'Laki-laki','P'=>'Perempuan'],true);
$form->addField('agama','Agama','select',['Islam'=>'Islam','Kristen'=>'Kristen','Katolik'=>'Katolik','Hindu'=>'Hindu','Budha'=>'Budha'],true,'Islam');
$form->addField('hobi','Hobi','checkbox',['Membaca'=>'Membaca','Coding'=>'Coding','Traveling'=>'Traveling'],false,['Coding']);
$form->addField('alamat','Alamat Lengkap','textarea',[],true,'Cikarang');
echo '<!doctype html><html lang="id"><meta charset="utf-8"><link rel="stylesheet" href="assets/style.css"><main class="wrap"><h1>Latihan 2 — Form Mahasiswa</h1>';
$form->displayForm();echo '</main></html>';

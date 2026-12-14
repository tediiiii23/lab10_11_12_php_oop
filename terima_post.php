<?php
function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: form_input.php');exit;}
$errors=[];
foreach(['nama','email','pass','tanggal_lahir','jenis_kelamin','agama','alamat'] as $key)if(trim((string)($_POST[$key]??''))==='')$errors[]='Kolom '.$key.' wajib diisi.';
if(!filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL))$errors[]='Email tidak valid.';
$hobi=$_POST['hobi']??[];if(!is_array($hobi))$hobi=[];
echo '<!doctype html><html lang="id"><meta charset="utf-8"><link rel="stylesheet" href="assets/style.css"><main class="wrap"><h1>Hasil POST</h1>';
if($errors)foreach($errors as $err)echo '<p class="error">'.e($err).'</p>';
else {foreach(['nama','email','tanggal_lahir','jenis_kelamin','agama','alamat'] as $key)echo '<p><b>'.e($key).':</b> '.e($_POST[$key]).'</p>';echo '<p><b>Hobi:</b> '.e(implode(', ',$hobi)).'</p><p>Password diterima tetapi tidak ditampilkan kembali demi keamanan.</p>';}
echo '<a href="form_input.php">Kembali</a></main></html>';

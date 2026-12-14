<?php
require_once __DIR__.'/../_common.php';$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nama=trim((string)($_POST['nama']??''));$email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
 if(!validateText($nama,1,100))$errors[]='Nama wajib diisi.';
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>120)$errors[]='Email tidak valid.';
 if(strlen($password)<8)$errors[]='Password minimal 8 karakter.';
 if(!$errors){try{
  db()->insertUser($nama,$email,password_hash($password,PASSWORD_DEFAULT));
  redirectTo('user','Pengguna berhasil ditambahkan.');
 }catch(Throwable $e){error_log($e->getMessage());$errors[]='Penyimpanan gagal; pastikan email belum digunakan.';}}
}
echo '<h2>Tambah Pengguna (OOP)</h2>';
foreach($errors as $error)echo '<p class="error">'.esc($error).'</p>';
?>
<form method="post"><label>Nama Lengkap</label><input name="nama" type="text" maxlength="100" required>
<label>Email</label><input name="email" type="email" maxlength="120" required>
<label>Password (minimal 8 karakter)</label><input name="password" type="password" minlength="8" required>
<button type="submit">Simpan Pengguna</button></form>

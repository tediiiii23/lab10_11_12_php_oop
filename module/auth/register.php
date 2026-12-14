<?php
$pesan='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nama=trim((string)($_POST['nama']??''));
 $email=trim((string)($_POST['email']??''));
 $password=(string)($_POST['password']??'');
 $konfirmasi=(string)($_POST['konfirmasi']??'');
 if($nama===''||strlen($nama)>100||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>120){$pesan='Nama dan email yang valid wajib diisi.';}
 elseif(strlen($password)<8){$pesan='Password minimal 8 karakter.';}
 elseif($password!==$konfirmasi){$pesan='Konfirmasi password tidak sama.';}
 else{
  try{
   $db=new Database();
   if($db->findUserByEmail($email)){$pesan='Email sudah terdaftar.';}
   else{
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $pesan=$db->registerUser($nama,$email,$hash)?'Registrasi berhasil. Silakan login.':'Registrasi gagal.';
   }
  }catch(Throwable $e){error_log($e->getMessage());$pesan='Terjadi kesalahan pada proses registrasi.';}
 }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if($pesan!==''): ?><p class="notice"><?= htmlspecialchars($pesan,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?>
<form method="post">
 <label>Nama Lengkap</label><input type="text" name="nama" maxlength="100" required>
 <label>Email</label><input type="email" name="email" maxlength="120" required>
 <label>Password (minimal 8 karakter)</label><input type="password" name="password" minlength="8" required>
 <label>Konfirmasi Password</label><input type="password" name="konfirmasi" minlength="8" required>
 <button type="submit">Daftar</button>
</form><p><a href="/lab10_php_oop/auth/login">Sudah punya akun? Login</a></p>

<?php
$pesan='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
 try{
  $db=new Database();$user=$db->findUserByEmail($email);
  if($user&&is_string($user['password_hash'])&&password_verify($password,$user['password_hash'])){
   session_regenerate_id(true);
   $_SESSION['user']=['id'=>(int)$user['id'],'nama'=>$user['nama'],'email'=>$user['email'],'role'=>$user['role']];
   header('Location: /lab10_php_oop/dashboard/index');exit;
  }
  $pesan='Email atau password tidak sesuai.';
 }catch(Throwable $e){error_log($e->getMessage());$pesan='Terjadi kesalahan saat login.';}
}
?>
<h2>Login Pengguna</h2>
<?php if($pesan!==''):?><p class="error"><?= htmlspecialchars($pesan,ENT_QUOTES,'UTF-8') ?></p><?php endif;?>
<form method="post"><label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" required><button type="submit">Login</button></form>
<p><a href="/lab10_php_oop/auth/register">Belum punya akun? Registrasi</a></p>

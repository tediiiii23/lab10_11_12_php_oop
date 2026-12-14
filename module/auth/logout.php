<?php
// Sesuai contoh dasar modul: route logout mengakhiri session dan cookie.
$_SESSION=[];
if(ini_get('session.use_cookies')){
 $p=session_get_cookie_params();
 setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);
}
session_destroy();
header('Location: /lab10_php_oop/auth/login');exit;

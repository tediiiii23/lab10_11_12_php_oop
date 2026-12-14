<?php
$uri=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if($uri==='/lab10_php_oop/__test_session_user'||$uri==='/lab10_php_oop/__test_session_admin'){
 session_start();$_SESSION['user']=['id'=>5,'nama'=>'Tester','email'=>'test@example.test','role'=>str_ends_with($uri,'admin')?'admin':'user'];header('Content-Type: text/plain');echo 'SIMULATED SESSION';return true;
}
if($uri==='/lab10_php_oop/__test_logout_session'){
 session_start(); echo empty($_SESSION['user'])?'SESSION_EMPTY':'SESSION_ACTIVE';return true;
}
if(preg_match('~^/lab10_php_oop/(module|class|template|database)/~',$uri)||$uri==='/lab10_php_oop/config.php'){
 http_response_code(403);echo '403 Restricted source';return true;
}
$prefix='/lab10_php_oop/';
if(!str_starts_with($uri,$prefix)){http_response_code(404);echo 'no app';return true;}
$rel=substr($uri,strlen($prefix));
$path=dirname(__DIR__).'/'.$rel;
if($rel!==''&&is_file($path)){return false;}
$_SERVER['PATH_INFO']='/'.$rel;
require dirname(__DIR__).'/index.php';

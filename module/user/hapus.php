<?php
require_once __DIR__.'/../_common.php';if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);return;}
$id=(int)($_POST['id']??0);if($id<=0){http_response_code(400);return;}
try{db()->deleteUser($id);redirectTo('user','Pengguna berhasil dihapus.');}catch(Throwable $e){error_log($e->getMessage());echo '<p class="error">Gagal menghapus.</p>';}

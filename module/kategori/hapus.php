<?php
require_once __DIR__.'/../_common.php';if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo 'Method tidak diizinkan';return;}
$id=(int)($_POST['id']??0);if($id<=0){http_response_code(400);echo 'ID salah';return;}
try{db()->run('DELETE FROM kategori WHERE id=?','i',[$id]);redirectTo('kategori','Data berhasil dihapus.');}catch(Throwable $e){error_log($e->getMessage());echo '<p class="error">Data tidak dapat dihapus. Mungkin masih digunakan oleh data lain.</p>';}

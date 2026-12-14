<?php
// Praktikum 11: sesi dan pemeriksaan akses harus aktif sebelum output HTML.
if(session_status()===PHP_SESSION_NONE)session_start();
ob_start(); // Modul CRUD lama menampilkan HTML sebelum memanggil redirectTo().
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
require_once __DIR__.'/class/Database.php';
require_once __DIR__.'/class/Form.php';
require_once __DIR__.'/class/Auth.php';
// REQUEST_URI lebih konsisten pada XAMPP jika rewrite ke index.php tidak mengisi PATH_INFO.
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = '/lab10_php_oop';
$path = '/artikel/index';
if ($uriPath === $base || $uriPath === $base . '/') {
    $path = '/artikel/index';
} elseif (strncasecmp($uriPath, $base . '/', strlen($base) + 1) === 0) {
    $path = substr($uriPath, strlen($base));
    if ($path === '/index.php' || $path === '/index.php/') {
        $path = '/artikel/index';
    } elseif (strncasecmp($path, '/index.php/', 11) === 0) {
        $path = substr($path, 10);
    }
} elseif (!empty($_SERVER['PATH_INFO'])) {
    $path = $_SERVER['PATH_INFO'];
}
$parts = array_values(array_filter(explode('/', trim($path, '/'))));
$module=$parts[0]??'artikel';$page=$parts[1]??'index';
$key=$module.'/'.$page;
$routes=[];
foreach(['artikel'=>['index','tambah','ubah','hapus'], 'kategori'=>['index','tambah','ubah','hapus'], 'user'=>['index','tambah','hapus'], 'barang'=>['index','tambah','ubah','hapus']] as $mod=>$pages){
 foreach($pages as $name)$routes[$mod.'/'.$name]=__DIR__.'/module/'.$mod.'/'.$name.'.php';
}
$routes += [
 'auth/register'=>__DIR__.'/module/auth/register.php',
 'auth/login'=>__DIR__.'/module/auth/login.php',
 'auth/logout'=>__DIR__.'/module/auth/logout.php',
 'dashboard/index'=>__DIR__.'/module/dashboard/index.php',
 'profil/index'=>__DIR__.'/module/profil/index.php',
 'admin/kelola'=>__DIR__.'/module/admin/kelola.php',
 'artikel/api-demo'=>__DIR__.'/module/artikel/api-demo.php',
];
$protected=['dashboard/index','profil/index','artikel/tambah','artikel/ubah','artikel/hapus',
 'kategori/tambah','kategori/ubah','kategori/hapus','barang/tambah','barang/ubah','barang/hapus',
 'user/tambah','user/hapus'];
if($key==='admin/kelola')Auth::requireRole('admin');
elseif(in_array($key,$protected,true))Auth::requireLogin();
// Proses logout ditangani sebelum template dibuat.
if($key==='auth/logout'){require $routes[$key];exit;}
include __DIR__.'/template/header.php';
include __DIR__.'/template/sidebar.php';
if(isset($routes[$key])){
 try{require $routes[$key];}
 catch(Throwable $e){error_log($e->getMessage());http_response_code(500);echo '<p class="error">Terjadi kesalahan aplikasi. Periksa konfigurasi server.</p>';}
}else{http_response_code(404);echo '<h2>404 — Halaman tidak ditemukan</h2><p>Rute tidak terdaftar.</p>';}
include __DIR__.'/template/footer.php';
ob_end_flush();

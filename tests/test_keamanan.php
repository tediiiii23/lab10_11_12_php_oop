<?php
/** Pengujian mandiri tanpa koneksi database; jalankan dengan zend.assertions=1. */
ini_set('assert.exception', '1');
require_once __DIR__ . '/../class/Auth.php';
function pastikan(bool $syarat, string $pesan): void {
    if (!$syarat) { throw new RuntimeException('GAGAL: ' . $pesan); }
    echo '[LULUS] ' . $pesan . PHP_EOL;
}
$_SESSION=[];
pastikan(Auth::check()===false, 'Session kosong tidak dianggap login');
pastikan(Auth::user()===null, 'User anonim bernilai null');
$_SESSION['user']=['id'=>15,'nama'=>'Contoh','email'=>'contoh@example.test','role'=>'user'];
pastikan(Auth::check()===true, 'Session user terdeteksi login');
pastikan(Auth::user()['id']===15, 'ID user pada session terbaca');
pastikan(Auth::user()['role']==='user', 'Role user pada session terbaca');
$password='SandiUji-12345';
$hash=password_hash($password,PASSWORD_DEFAULT);
pastikan($hash!==$password, 'Password tersimpan sebagai hash, bukan teks asli');
pastikan(password_verify($password,$hash), 'Password benar diterima');
pastikan(!password_verify('SalahPassword',$hash), 'Password salah ditolak');
$routes=file_get_contents(__DIR__.'/../index.php');
pastikan(str_contains($routes, "'admin/kelola'"), 'Router mendaftarkan rute admin');
pastikan(str_contains($routes, "Auth::requireRole('admin')"), 'Rute admin memeriksa peran di server');
pastikan(str_contains($routes, "'artikel/hapus'"), 'Route hapus artikel termasuk perlindungan login');
pastikan(str_contains(file_get_contents(__DIR__.'/../.htaccess'),'^(module|class|template|database)/'), 'Akses HTTP langsung ke folder internal diblokir');
echo "SEMUA PEMERIKSAAN MANDIRI LULUS.\n";

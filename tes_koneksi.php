<?php
require_once __DIR__.'/class/Database.php';
try{$db=new Database();echo 'Koneksi database berhasil. Jumlah user: '.count($db->getAllUsers());$db->close();}catch(Throwable $e){http_response_code(500);echo 'Koneksi database gagal. Periksa XAMPP, database latihan_oop dan config.php.';}

<?php
session_start();
require_once __DIR__.'/../class/Auth.php';
$_SESSION=[];
assert(Auth::check()===false);
assert(Auth::user()===null);
$_SESSION['user']=['id'=>8,'nama'=>'Uji','email'=>'uji@example.com','role'=>'user'];
assert(Auth::check()===true);
assert(Auth::user()['id']===8);
// Peran admin diuji melalui HTTP 403 dan status login pada pengujian di browser.
echo "Pemeriksaan Auth::check() dan Auth::user() selesai.\n";

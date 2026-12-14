<?php
// Smoke test offline: validasi struktur kode P12 tanpa perlu MySQL.
$root=dirname(__DIR__);
$routes=file_get_contents($root.'/index.php');
$api=file_get_contents($root.'/api/artikel.php');
$js=file_get_contents($root.'/assets/js/artikel-api.js');
$assertions=[
 'Route demo whitelist'=>str_contains($routes,"'artikel/api-demo'"),
 'GET, POST, PUT, PATCH, DELETE'=>count(array_filter(['GET','POST','PUT','PATCH','DELETE'],fn($m)=>str_contains($api,"'".$m."'")))===5,
 'Session POST'=>str_contains($api,'isset($_SESSION[\'user\'][\'id\'])'),
 'CSRF'=>str_contains($api,'HTTP_X_CSRF_TOKEN'),
 'Prepared statement'=>str_contains($api,'$db->run('),
 'Fetch JSON'=>str_contains($js,'response.json()'),
 'XSS safe rendering'=>str_contains($js,'textContent'),
];
foreach($assertions as $name=>$ok){echo ($ok?'[LULUS] ':'[GAGAL] ').$name.PHP_EOL; if(!$ok)exit(1);}
echo 'Semua pemeriksaan statis P12 lulus (bukan bukti uji HTTP/DB).'.PHP_EOL;

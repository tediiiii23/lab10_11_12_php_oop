<?php
/** Praktikum 12 — endpoint JSON independen dari template HTML. */
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
require_once __DIR__ . '/../class/Database.php';

function apiReply(int $status, array $payload): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
function validId(mixed $id): ?int {
    if (!is_scalar($id) || filter_var($id, FILTER_VALIDATE_INT) === false) return null;
    $result=(int)$id;
    return $result>0 ? $result : null;
}
function jsonInput(): array {
    $raw=file_get_contents('php://input');
    if (!is_string($raw) || $raw === '' || strlen($raw)>20000) apiReply(400,['success'=>false,'message'=>'Body JSON kosong atau terlalu besar']);
    try { $data=json_decode($raw,true,512,JSON_THROW_ON_ERROR); }
    catch (JsonException $e) { apiReply(400,['success'=>false,'message'=>'Format JSON tidak valid']); }
    if (!is_array($data) || array_is_list($data)) apiReply(400,['success'=>false,'message'=>'Body harus berupa objek JSON']);
    return $data;
}
function validatedArticle(array $body, ?array $previous=null): array {
    $merged=$previous === null ? $body : array_replace($previous,$body);
    $judul=trim((string)($merged['judul']??''));
    $isi=trim((string)($merged['isi']??''));
    $tag=trim((string)($merged['tag']??''));
    $status=(string)($merged['status']??'draft');
    $kategori=validId($merged['kategori_id']??null);
    if ($judul==='' || mb_strlen($judul)>120 || $isi==='' || mb_strlen($isi)>2000 || mb_strlen($tag)>200 || !in_array($status,['draft','terbit'],true) || $kategori===null) {
        apiReply(400,['success'=>false,'message'=>'Isi judul (1–120), isi (1–2000), kategori, status dan panjang tag harus valid']);
    }
    return ['judul'=>$judul,'isi'=>$isi,'tag'=>$tag,'status'=>$status,'kategori_id'=>$kategori];
}
$method=$_SERVER['REQUEST_METHOD']??'GET';
if (!in_array($method,['GET','POST','PUT','PATCH','DELETE'],true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    apiReply(405,['success'=>false,'message'=>'Method tidak diizinkan']);
}
if ($method!=='GET') {
    if (!isset($_SESSION['user']['id'])) apiReply(401,['success'=>false,'message'=>'Silakan login terlebih dahulu']);
    if (!hash_equals((string)($_SESSION['p12_csrf']??''),(string)($_SERVER['HTTP_X_CSRF_TOKEN']??'')) || empty($_SESSION['p12_csrf'])) {
        apiReply(403,['success'=>false,'message'=>'Token keamanan tidak valid. Muat ulang halaman demo.']);
    }
    if (!in_array(strtolower(trim((string)($_SERVER['CONTENT_TYPE']??''))),['application/json','application/json; charset=utf-8'],true) && $method!=='DELETE') {
        apiReply(400,['success'=>false,'message'=>'Gunakan Content-Type: application/json']);
    }
}
try {
    $db=new Database();
    if ($method==='GET') {
        // Kategori dipanggil oleh halaman demo, selain itu mengembalikan daftar artikel.
        if (($_GET['resource']??'')==='kategori') {
            apiReply(200,['success'=>true,'data'=>$db->all('SELECT id,nama FROM kategori ORDER BY nama')]);
        }
        $id=isset($_GET['id'])?validId($_GET['id']):null;
        if (isset($_GET['id']) && $id===null) apiReply(400,['success'=>false,'message'=>'ID tidak valid']);
        $cols='SELECT a.id,a.judul,a.isi,a.tag,a.status,a.kategori_id,k.nama AS kategori FROM artikel a LEFT JOIN kategori k ON k.id=a.kategori_id';
        if ($id!==null) {
            $item=$db->one($cols.' WHERE a.id=?','i',[$id]);
            if (!$item) apiReply(404,['success'=>false,'message'=>'Artikel tidak ditemukan']);
            apiReply(200,['success'=>true,'data'=>$item]);
        }
        apiReply(200,['success'=>true,'data'=>$db->all($cols.' ORDER BY a.id DESC')]);
    }
    if ($method==='POST') {
        $v=validatedArticle(jsonInput());
        if (!$db->one('SELECT id FROM kategori WHERE id=?','i',[$v['kategori_id']])) apiReply(400,['success'=>false,'message'=>'Kategori tidak ditemukan']);
        $stmt=$db->run('INSERT INTO artikel (judul,kategori_id,status,tag,isi) VALUES (?,?,?,?,?)','sisss',[$v['judul'],$v['kategori_id'],$v['status'],$v['tag'],$v['isi']]);
        apiReply(201,['success'=>true,'message'=>'Artikel berhasil ditambahkan','id'=>$stmt->insert_id]);
    }
    $id=validId($_GET['id']??null);
    if ($id===null) apiReply(400,['success'=>false,'message'=>'ID tidak valid']);
    $old=$db->one('SELECT id,judul,isi,tag,status,kategori_id FROM artikel WHERE id=?','i',[$id]);
    if (!$old) apiReply(404,['success'=>false,'message'=>'Artikel tidak ditemukan']);
    if ($method==='DELETE') {
        $stmt=$db->run('DELETE FROM artikel WHERE id=?','i',[$id]);
        apiReply(200,['success'=>true,'message'=>'Artikel berhasil dihapus','affected_rows'=>$stmt->affected_rows]);
    }
    $v=validatedArticle(jsonInput(),$method==='PATCH'?$old:null);
    if (!$db->one('SELECT id FROM kategori WHERE id=?','i',[$v['kategori_id']])) apiReply(400,['success'=>false,'message'=>'Kategori tidak ditemukan']);
    $stmt=$db->run('UPDATE artikel SET judul=?, kategori_id=?, status=?, tag=?, isi=? WHERE id=?','sisssi',[$v['judul'],$v['kategori_id'],$v['status'],$v['tag'],$v['isi'],$id]);
    apiReply(200,['success'=>true,'message'=>'Artikel berhasil diperbarui','affected_rows'=>$stmt->affected_rows]);
} catch (Throwable $e) {
    error_log('[P12 API] '.$e->getMessage());
    apiReply(500,['success'=>false,'message'=>'Terjadi kesalahan pada server']);
}

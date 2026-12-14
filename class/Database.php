<?php
class Database {
 private mysqli $conn;
 public function __construct() {
  $c=require __DIR__.'/../config.php';
  try { $this->conn=new mysqli($c['host'],$c['username'],$c['password'],$c['db_name'],$c['port']); $this->conn->set_charset('utf8mb4'); }
  catch(mysqli_sql_exception $e) { error_log($e->getMessage()); throw new RuntimeException('Koneksi database gagal. Periksa MySQL dan config.php.'); }
 }
 public function query(string $sql): mysqli_result|bool {return $this->conn->query($sql);}
 public function run(string $sql,string $types='',array $values=[]): mysqli_stmt {
  $stmt=$this->conn->prepare($sql);
  if($types!=='') $stmt->bind_param($types,...$values);
  $stmt->execute(); return $stmt;
 }
 public function all(string $sql,string $types='',array $values=[]):array {return $this->run($sql,$types,$values)->get_result()->fetch_all(MYSQLI_ASSOC);}
 public function one(string $sql,string $types='',array $values=[]):?array {return $this->all($sql,$types,$values)[0]??null;}
 public function getAllUsers():array {return $this->all('SELECT id,nama,email FROM users ORDER BY id DESC');}
 public function insertUser(string $nama,string $email,string $passwordHash=''):bool {
  if ($passwordHash==='') throw new InvalidArgumentException('Hash password diperlukan.');
  return $this->registerUser($nama,$email,$passwordHash);
 }
 public function findUserByEmail(string $email):?array {
  return $this->one('SELECT id,nama,email,password_hash,role FROM users WHERE email=? LIMIT 1','s',[$email]);
 }
 public function registerUser(string $nama,string $email,string $passwordHash):bool {
  return $this->run('INSERT INTO users (nama,email,password_hash,role) VALUES (?,?,?,?)','ssss',[$nama,$email,$passwordHash,'user'])->affected_rows===1;
 }
 public function deleteUser(int $id):bool {return $this->run('DELETE FROM users WHERE id=?','i',[$id])->affected_rows===1;}
 public function close():void {$this->conn->close();}
}

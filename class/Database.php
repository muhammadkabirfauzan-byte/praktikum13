<?php
class Database { private mysqli $conn; public function __construct(){ $c=require __DIR__.'/../config.php'; mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT); $this->conn=new mysqli($c['host'],$c['username'],$c['password'],$c['database']); $this->conn->set_charset('utf8mb4'); }
 public function all(string $sql, string $types='', array $params=[]): array {$s=$this->conn->prepare($sql); if($types)$s->bind_param($types,...$params); $s->execute(); return $s->get_result()->fetch_all(MYSQLI_ASSOC);}
 public function one(string $sql,string $types='',array $params=[]): ?array {$r=$this->all($sql,$types,$params);return $r[0]??null;}
 public function execute(string $sql,string $types='',array $params=[]): int {$s=$this->conn->prepare($sql);if($types)$s->bind_param($types,...$params);$s->execute();return $s->affected_rows;}
 public function insertId(): int{return $this->conn->insert_id;}

 public function findUserByEmail(string $email): ?array
 {
     return $this->one(
         "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1",
         "s",
         [$email]
     );
 }

 public function registerUser(string $nama, string $email, string $passwordHash): bool
 {
     $role = "user";
     return $this->execute(
         "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)",
         "ssss",
         [$nama, $email, $passwordHash, $role]
     ) > 0;
 }
}

<?php
// Stores PHP sessions in MySQL so logins work across multiple server instances.

class DbSessionHandler implements SessionHandlerInterface {
   private $conn;

   public function __construct($conn){
      $this->conn = $conn;
   }

   public function open($path, $name): bool { return true; }
   public function close(): bool { return true; }

   public function read($id): string|false {
      $result = db_query($this->conn, "SELECT data FROM `sessions` WHERE id = ? AND expires_at > ?", [$id, time()]);
      $row = mysqli_fetch_assoc($result);
      return $row ? $row['data'] : '';
   }

   public function write($id, $data): bool {
      $expires = time() + (int)ini_get('session.gc_maxlifetime');
      db_query($this->conn, "REPLACE INTO `sessions`(id, data, expires_at) VALUES(?, ?, ?)", [$id, $data, $expires]);
      return true;
   }

   public function destroy($id): bool {
      db_query($this->conn, "DELETE FROM `sessions` WHERE id = ?", [$id]);
      return true;
   }

   public function gc($max_lifetime): int|false {
      db_query($this->conn, "DELETE FROM `sessions` WHERE expires_at <= ?", [time()]);
      return mysqli_affected_rows($this->conn);
   }
}

<?php

class Database {
    private $host = "localhost";
    private $db = "joachims_boutique";
    private $user = "root";
    private $pass = "";
    private $pdo;

    public function connect() {
        if ($this->pdo === null) {
            try {
                $dsn = "mysql:host=$this->host;dbname=$this->db;charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
            } catch (PDOException $e) {
                // In a production environment, you should log this error and show a generic message
                die("Connection failed: " . $e->getMessage());
            }
        }
        return $this->pdo;
    }
}
?>

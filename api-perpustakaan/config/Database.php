<?php

class Database {

    private $host = "localhost";
    private $db = "db_perpustakaan";
    private $user = "root";
    private $pass = "";

    public function connect(): PDO {

        $pdo = new PDO(
            "mysql:host=$this->host;dbname=$this->db;charset=utf8mb4",
            $this->user,
            $this->pass
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo;
    }
}

?>

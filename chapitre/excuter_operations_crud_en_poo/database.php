<?php

class Database {
    private $host= "localhost";
    private $dbname= "blogdb";
    private $username= "root";
    private $password= "";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
        $this->conn = new PDO("mysl:host={$this->host};dbname={$this->dbname};charset=utf8 , $this->username , $this->username, $this->password");
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Erreur de connexion :" . $e->getMessage();
        }
        return $this->conn;
    }
}
<?php

class Database
{

    private $host = "mysql-ITSI";
    private $db_name = "db_prodisec";
    private $username = "root";
    private $password = "neodanmilli";
    public $conn;

    public function conectar()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

        return $this->conn;
    }
}

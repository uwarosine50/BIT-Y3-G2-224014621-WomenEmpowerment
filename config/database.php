<?php

class Database
{
    private $host = "localhost";
    private $port = "3306";
    private $db_name = "women_empowerment";
    private $username = "root";
    private $password = "";

    public function connect()
    {
        try {

            $conn = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $conn->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            $conn->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );

            return $conn;

        } catch (PDOException $e) {

            die(
                "Database connection failed: " .
                $e->getMessage()
            );
        }
    }
}
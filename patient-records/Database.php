<?php

class Database
{
    private $host = "localhost";
    private $database = "smartcare_db";
    private $username = "root";
    private $password = "";

    private $connection = null;

    // Connect to MySQL database
    public function connect()
    {
        try {

            if ($this->connection === null) {

                $this->connection = new PDO(
                    "mysql:host=" . $this->host . ";dbname=" . $this->database . ";charset=utf8mb4",
                    $this->username,
                    $this->password
                );

                $this->connection->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );
            }

            return $this->connection;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            throw new Exception("Database connection failed.");
        }
    }

    // Execute prepared statements
    public function execute($sql, $params = [])
    {
        $statement = $this->connect()->prepare($sql);

        $statement->execute($params);

        return $statement;
    }
}
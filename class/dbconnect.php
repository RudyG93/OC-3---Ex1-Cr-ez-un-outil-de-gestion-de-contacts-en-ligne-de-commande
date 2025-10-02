<?php

declare(strict_types=1);

require_once 'configdb.php';

class DBConnect
{
    private static ?DBConnect $instance = null;
    private \PDO $connection;

    private function __construct()
    {
        $this->connection = new \PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
    }

    public static function getInstance(): DBConnect
    {
        if (self::$instance === null) {
            self::$instance = new DBConnect();
        }
        return self::$instance;
    }

    public function getConnection(): \PDO
    {
        return $this->connection;
    }
}

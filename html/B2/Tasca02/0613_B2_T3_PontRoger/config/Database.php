<?php
declare(strict_types=1);

namespace App;

use PDO;

class Database
{
    private PDO $connection;
    public static ?Database $instance = null;

    private string $host = 'localhost'; 
    private string $dbname = 'DB';
    private string $username = 'root';
    private string $password = '';

    private function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

        $this->connection = new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    private static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function getConnection(): PDO {
        return $this->connection;
    }

    private function __clone() {}

    private function __wakeup() {
        throw new \Exception("No es pot desaralitzar un Singleton");
    }
}

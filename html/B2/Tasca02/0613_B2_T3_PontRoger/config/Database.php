<?php
declare(strict_types=1);

// Classe Singleton que gestiona una única connexió PDO a la base de dades MySQL
class Database
{
    private PDO $connection;
    private static ?Database $instance = null;

    private string $host;
    private string $dbname;
    private string $username;
    private string $password;

    // Constructor privat per evitar crear més d'una connexió (patró Singleton)
    // Per defecte usa valors d'XAMPP (localhost, root, sense contrasenya) i si s'executa a Docker agafa les variables d'entorn
    private function __construct()
    {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->dbname = getenv('DB_NAME') ?: 'mini_mvc';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';

        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new Exception('Error de connexió amb la base de dades: ' . $e->getMessage());
        }
    }

    // Retorna sempre la mateixa instància de Database
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Retorna l'objecte PDO per executar consultes preparades
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    // Impedeix clonar la instància Singleton
    private function __clone()
    {
    }

    // Impedeix deserialitzar la instància Singleton
    public function __wakeup(): void
    {
        throw new Exception('No es pot deserialitzar un Singleton');
    }
}

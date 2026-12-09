<?php
declare(strict_types=1);


class Tasca
{
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $stmt =  $this->pdo->query("SELECT * FROM tasques");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM tasques WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $tasca = $stmt->fetch();
        return $tasca === false ? null : $tasca;
    } 

    public function create(string $nom): int {
        $stmt = $this->pdo->prepare("INSERT INTO tasques (nom) VALUES (:nom)");
        $stmt->execute(['nom' => $nom]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $nom): bool {
        $stmt = $this->pdo->prepare("UPDATE tasques SET nom = :nom WHERE id = :id");
        $stmt->execute(['id' => $id, 'nom' => $nom]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM tasques WHERE id = :id ");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
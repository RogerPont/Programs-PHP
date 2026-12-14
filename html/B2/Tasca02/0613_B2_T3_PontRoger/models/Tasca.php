<?php
declare(strict_types=1);

// Model que gestiona les operacions CRUD de la taula tasques amb PDO i sentències preparades
class Tasca
{
    private PDO $pdo;

    // Obté la connexió PDO a través del Singleton Database
    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Retorna totes les tasques ordenades de la més recent a la més antiga
    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT id, nom FROM tasques ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    // Cerca una tasca pel seu identificador o retorna null si no existeix
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, nom FROM tasques WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $tasca = $stmt->fetch();
        return $tasca === false ? null : $tasca;
    }

    // Insereix una nova tasca i retorna el seu ID autogenerat
    public function create(string $nom): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO tasques (nom) VALUES (:nom)');
        $stmt->execute(['nom' => $nom]);
        return (int) $this->pdo->lastInsertId();
    }

    // Actualitza el nom d'una tasca existent i retorna true si s'ha executat correctament
    public function update(int $id, string $nom): bool
    {
        $stmt = $this->pdo->prepare('UPDATE tasques SET nom = :nom WHERE id = :id');
        return $stmt->execute(['id' => $id, 'nom' => $nom]);
    }

    // Elimina una tasca per ID i retorna true si s'ha esborrat algun registre
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasques WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}

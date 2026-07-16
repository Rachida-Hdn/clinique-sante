<?php
require_once __DIR__ . '/../config/Database.php';

class Specialite
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM specialites ORDER BY nom')->fetchAll();
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM specialites')->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM specialites WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $nom, string $icone = '', string $description = ''): int
    {
        $stmt = $this->db->prepare('INSERT INTO specialites (nom, icone, description) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $icone, $description]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $nom, string $icone, string $description): bool
    {
        $stmt = $this->db->prepare('UPDATE specialites SET nom = ?, icone = ?, description = ? WHERE id = ?');
        return $stmt->execute([$nom, $icone, $description, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM specialites WHERE id = ?');
        return $stmt->execute([$id]);
    }
}

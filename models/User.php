<?php
require_once __DIR__ . '/../config/Database.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (nom, prenom, email, telephone, password, role) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['telephone'] ?? null,
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['role'] ?? 'patient',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function verifyPassword(string $email, string $password): array|false
    {
        $user = $this->findByEmail($email);
        if ($user && $user['statut'] === 'actif' && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function updateProfile(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET nom = ?, prenom = ?, telephone = ? WHERE id = ?'
        );
        return $stmt->execute([$data['nom'], $data['prenom'], $data['telephone'] ?? null, $id]);
    }

    public function updatePhoto(int $id, string $photoPath): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET photo = ? WHERE id = ?');
        return $stmt->execute([$photoPath, $id]);
    }

    public function changePassword(int $id, string $newPassword): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = ? WHERE id = ?');
        return $stmt->execute([password_hash($newPassword, PASSWORD_BCRYPT), $id]);
    }

    public function getAll(?string $role = null): array
    {
        if ($role) {
            $stmt = $this->db->prepare('SELECT * FROM users WHERE role = ? ORDER BY created_at DESC');
            $stmt->execute([$role]);
        } else {
            $stmt = $this->db->query('SELECT * FROM users ORDER BY created_at DESC');
        }
        return $stmt->fetchAll();
    }

    public function countByRole(string $role): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE role = ?');
        $stmt->execute([$role]);
        return (int)$stmt->fetchColumn();
    }

    public function toggleStatut(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET statut = IF(statut = 'actif', 'inactif', 'actif') WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }
}

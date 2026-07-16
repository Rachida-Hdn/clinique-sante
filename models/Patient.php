<?php
require_once __DIR__ . '/../config/Database.php';

class Patient
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(int $userId, array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO patients (user_id, cin, date_naissance, sexe, adresse, ville, groupe_sanguin, allergies, antecedents, contact_urgence)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $data['cin'] ?? null,
            $data['date_naissance'] ?? null,
            $data['sexe'] ?? null,
            $data['adresse'] ?? null,
            $data['ville'] ?? null,
            $data['groupe_sanguin'] ?? null,
            $data['allergies'] ?? null,
            $data['antecedents'] ?? null,
            $data['contact_urgence'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM patients WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT p.*, u.nom, u.prenom, u.email, u.telephone, u.photo, u.statut
                FROM patients p JOIN users u ON p.user_id = u.id WHERE p.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getAllWithDetails(): array
    {
        $sql = "SELECT p.*, u.nom, u.prenom, u.email, u.telephone, u.photo, u.statut, u.created_at
                FROM patients p JOIN users u ON p.user_id = u.id ORDER BY u.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE patients SET cin = ?, date_naissance = ?, sexe = ?, adresse = ?, ville = ?, groupe_sanguin = ?, allergies = ?, antecedents = ?, contact_urgence = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['cin'] ?? null,
            $data['date_naissance'] ?? null,
            $data['sexe'] ?? null,
            $data['adresse'] ?? null,
            $data['ville'] ?? null,
            $data['groupe_sanguin'] ?? null,
            $data['allergies'] ?? null,
            $data['antecedents'] ?? null,
            $data['contact_urgence'] ?? null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $patient = $this->db->prepare('SELECT user_id FROM patients WHERE id = ?');
        $patient->execute([$id]);
        $row = $patient->fetch();
        if ($row) {
            $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
            return $stmt->execute([$row['user_id']]);
        }
        return false;
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM patients')->fetchColumn();
    }

    public function search(string $term): array
    {
        $sql = "SELECT p.*, u.nom, u.prenom, u.email, u.telephone
                FROM patients p JOIN users u ON p.user_id = u.id
                WHERE u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ? OR p.cin LIKE ?
                ORDER BY u.nom";
        $like = "%$term%";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$like, $like, $like, $like]);
        return $stmt->fetchAll();
    }
}

<?php
require_once __DIR__ . '/../config/Database.php';

class DossierMedical
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    private const SELECT_BASE = "SELECT d.*,
            up.nom AS patient_nom, up.prenom AS patient_prenom,
            um.nom AS medecin_nom, um.prenom AS medecin_prenom
        FROM dossiers_medicaux d
        JOIN patients p ON d.patient_id = p.id JOIN users up ON p.user_id = up.id
        JOIN medecins m ON d.medecin_id = m.id JOIN users um ON m.user_id = um.id";

    public function getAll(): array
    {
        return $this->db->query(self::SELECT_BASE . ' ORDER BY d.date_consultation DESC')->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT_BASE . ' WHERE d.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByPatient(int $patientId): array
    {
        $stmt = $this->db->prepare(self::SELECT_BASE . ' WHERE d.patient_id = ? ORDER BY d.date_consultation DESC');
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public function getByMedecin(int $medecinId): array
    {
        $stmt = $this->db->prepare(self::SELECT_BASE . ' WHERE d.medecin_id = ? ORDER BY d.date_consultation DESC');
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO dossiers_medicaux (patient_id, medecin_id, rendez_vous_id, date_consultation, diagnostic, traitement, ordonnance, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['patient_id'], $data['medecin_id'], $data['rendez_vous_id'] ?? null,
            $data['date_consultation'], $data['diagnostic'] ?? null, $data['traitement'] ?? null,
            $data['ordonnance'] ?? null, $data['notes'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE dossiers_medicaux SET date_consultation = ?, diagnostic = ?, traitement = ?, ordonnance = ?, notes = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['date_consultation'], $data['diagnostic'] ?? null, $data['traitement'] ?? null,
            $data['ordonnance'] ?? null, $data['notes'] ?? null, $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM dossiers_medicaux WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function countTotal(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM dossiers_medicaux')->fetchColumn();
    }
}

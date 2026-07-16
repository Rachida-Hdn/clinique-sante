<?php
require_once __DIR__ . '/../config/Database.php';

class Facture
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    private const SELECT_BASE = "SELECT f.*, up.nom AS patient_nom, up.prenom AS patient_prenom, up.email AS patient_email
        FROM factures f JOIN patients p ON f.patient_id = p.id JOIN users up ON p.user_id = up.id";

    public function getAll(): array
    {
        return $this->db->query(self::SELECT_BASE . ' ORDER BY f.date_facture DESC')->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT_BASE . ' WHERE f.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByPatient(int $patientId): array
    {
        $stmt = $this->db->prepare(self::SELECT_BASE . ' WHERE f.patient_id = ? ORDER BY f.date_facture DESC');
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO factures (numero_facture, patient_id, rendez_vous_id, montant, description, statut, mode_paiement, date_facture, date_paiement)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            generateNumeroFacture(), $data['patient_id'], $data['rendez_vous_id'] ?? null,
            $data['montant'], $data['description'] ?? null, $data['statut'] ?? 'impayee',
            $data['mode_paiement'] ?? null, $data['date_facture'], $data['date_paiement'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function marquerPayee(int $id, string $modePaiement): bool
    {
        $stmt = $this->db->prepare("UPDATE factures SET statut = 'payee', mode_paiement = ?, date_paiement = CURDATE() WHERE id = ?");
        return $stmt->execute([$modePaiement, $id]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE factures SET montant = ?, description = ?, statut = ?, mode_paiement = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['montant'], $data['description'] ?? null, $data['statut'] ?? 'impayee',
            $data['mode_paiement'] ?? null, $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM factures WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function totalEncaisse(): float
    {
        return (float)$this->db->query("SELECT COALESCE(SUM(montant),0) FROM factures WHERE statut = 'payee'")->fetchColumn();
    }

    public function totalImpaye(): float
    {
        return (float)$this->db->query("SELECT COALESCE(SUM(montant),0) FROM factures WHERE statut = 'impayee'")->fetchColumn();
    }

    public function countTotal(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM factures')->fetchColumn();
    }

    public function revenueParMois(): array
    {
        $sql = "SELECT DATE_FORMAT(date_facture, '%Y-%m') AS mois, SUM(montant) AS total
                FROM factures WHERE statut = 'payee'
                GROUP BY mois ORDER BY mois ASC LIMIT 12";
        return $this->db->query($sql)->fetchAll();
    }
}

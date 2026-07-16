<?php
require_once __DIR__ . '/../config/Database.php';

class RendezVous
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    private const SELECT_BASE = "SELECT r.*,
            up.nom AS patient_nom, up.prenom AS patient_prenom, up.telephone AS patient_telephone,
            um.nom AS medecin_nom, um.prenom AS medecin_prenom, s.nom AS specialite_nom
        FROM rendez_vous r
        JOIN patients p ON r.patient_id = p.id JOIN users up ON p.user_id = up.id
        JOIN medecins m ON r.medecin_id = m.id JOIN users um ON m.user_id = um.id
        LEFT JOIN specialites s ON m.specialite_id = s.id";

    public function getAll(): array
    {
        $sql = self::SELECT_BASE . ' ORDER BY r.date_rdv DESC, r.heure_rdv DESC';
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Recherche/filtre combiné : nom du patient, statut, date précise, médecin (optionnel).
     */
    public function searchAndFilter(string $term = '', string $statut = '', string $date = '', ?int $medecinId = null): array
    {
        $sql = self::SELECT_BASE . ' WHERE 1=1';
        $params = [];

        if ($term !== '') {
            $sql .= ' AND (up.nom LIKE ? OR up.prenom LIKE ?)';
            $like = "%$term%";
            array_push($params, $like, $like);
        }
        if ($statut !== '') {
            $sql .= ' AND r.statut = ?';
            $params[] = $statut;
        }
        if ($date !== '') {
            $sql .= ' AND r.date_rdv = ?';
            $params[] = $date;
        }
        if ($medecinId) {
            $sql .= ' AND r.medecin_id = ?';
            $params[] = $medecinId;
        }
        $sql .= ' ORDER BY r.date_rdv DESC, r.heure_rdv DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT_BASE . ' WHERE r.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByPatient(int $patientId): array
    {
        $stmt = $this->db->prepare(self::SELECT_BASE . ' WHERE r.patient_id = ? ORDER BY r.date_rdv DESC, r.heure_rdv DESC');
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public function getByMedecin(int $medecinId): array
    {
        $stmt = $this->db->prepare(self::SELECT_BASE . ' WHERE r.medecin_id = ? ORDER BY r.date_rdv DESC, r.heure_rdv DESC');
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll();
    }

    public function getUpcoming(int $limit = 5): array
    {
        $sql = self::SELECT_BASE . " WHERE r.date_rdv >= CURDATE() AND r.statut != 'annule'
                ORDER BY r.date_rdv ASC, r.heure_rdv ASC LIMIT " . (int)$limit;
        return $this->db->query($sql)->fetchAll();
    }

    public function isSlotTaken(int $medecinId, string $date, string $heure, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM rendez_vous WHERE medecin_id = ? AND date_rdv = ? AND heure_rdv = ? AND statut != 'annule'";
        $params = [$medecinId, $date, $heure];
        if ($excludeId) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Retourne les heures (format HH:MM) déjà réservées pour un médecin à une date donnée */
    public function getHeuresReservees(int $medecinId, string $date): array
    {
        $stmt = $this->db->prepare("SELECT heure_rdv FROM rendez_vous WHERE medecin_id = ? AND date_rdv = ? AND statut != 'annule'");
        $stmt->execute([$medecinId, $date]);
        return array_map(fn($h) => substr($h, 0, 5), $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO rendez_vous (patient_id, medecin_id, date_rdv, heure_rdv, motif, statut) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['patient_id'], $data['medecin_id'], $data['date_rdv'], $data['heure_rdv'],
            $data['motif'] ?? null, $data['statut'] ?? 'en_attente',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateStatut(int $id, string $statut): bool
    {
        $stmt = $this->db->prepare('UPDATE rendez_vous SET statut = ? WHERE id = ?');
        return $stmt->execute([$statut, $id]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE rendez_vous SET medecin_id = ?, date_rdv = ?, heure_rdv = ?, motif = ?, statut = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['medecin_id'], $data['date_rdv'], $data['heure_rdv'],
            $data['motif'] ?? null, $data['statut'] ?? 'en_attente', $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM rendez_vous WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function countByStatut(string $statut): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM rendez_vous WHERE statut = ?");
        $stmt->execute([$statut]);
        return (int)$stmt->fetchColumn();
    }

    public function countTotal(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM rendez_vous')->fetchColumn();
    }

    public function countToday(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM rendez_vous WHERE date_rdv = CURDATE() AND statut != 'annule'")->fetchColumn();
    }
}

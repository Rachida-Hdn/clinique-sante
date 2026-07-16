<?php
require_once __DIR__ . '/../config/Database.php';

class Medecin
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAllWithDetails(): array
    {
        $sql = "SELECT m.*, u.nom, u.prenom, u.email, u.telephone, u.photo, u.statut,
                       s.nom AS specialite_nom, s.icone AS specialite_icone
                FROM medecins m
                JOIN users u ON m.user_id = u.id
                LEFT JOIN specialites s ON m.specialite_id = s.id
                ORDER BY u.nom";
        return $this->db->query($sql)->fetchAll();
    }

    public function searchAndFilter(string $term = '', ?int $specialiteId = null): array
    {
        $sql = "SELECT m.*, u.nom, u.prenom, u.email, u.telephone, u.photo, u.statut,
                       s.nom AS specialite_nom, s.icone AS specialite_icone
                FROM medecins m
                JOIN users u ON m.user_id = u.id
                LEFT JOIN specialites s ON m.specialite_id = s.id
                WHERE 1=1";
        $params = [];
        if ($term !== '') {
            $sql .= " AND (u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ? OR s.nom LIKE ?)";
            $like = "%$term%";
            array_push($params, $like, $like, $like, $like);
        }
        if ($specialiteId) {
            $sql .= " AND m.specialite_id = ?";
            $params[] = $specialiteId;
        }
        $sql .= " ORDER BY u.nom";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT m.*, u.nom, u.prenom, u.email, u.telephone, u.photo, u.statut,
                       s.nom AS specialite_nom
                FROM medecins m
                JOIN users u ON m.user_id = u.id
                LEFT JOIN specialites s ON m.specialite_id = s.id
                WHERE m.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM medecins WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getBySpecialite(int $specialiteId): array
    {
        $sql = "SELECT m.*, u.nom, u.prenom, u.photo
                FROM medecins m JOIN users u ON m.user_id = u.id
                WHERE m.specialite_id = ? AND u.statut = 'actif'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$specialiteId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO medecins (user_id, specialite_id, num_ordre, description, horaire_debut, horaire_fin, jours_disponibles, tarif_consultation)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $data['specialite_id'] ?: null,
            $data['num_ordre'] ?? null,
            $data['description'] ?? null,
            $data['horaire_debut'] ?? '09:00:00',
            $data['horaire_fin'] ?? '17:00:00',
            $data['jours_disponibles'] ?? 'Lun,Mar,Mer,Jeu,Ven',
            $data['tarif_consultation'] ?? 200.00,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE medecins SET specialite_id = ?, num_ordre = ?, description = ?, horaire_debut = ?, horaire_fin = ?, jours_disponibles = ?, tarif_consultation = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['specialite_id'] ?: null,
            $data['num_ordre'] ?? null,
            $data['description'] ?? null,
            $data['horaire_debut'] ?? '09:00:00',
            $data['horaire_fin'] ?? '17:00:00',
            $data['jours_disponibles'] ?? 'Lun,Mar,Mer,Jeu,Ven',
            $data['tarif_consultation'] ?? 200.00,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $medecin = $this->db->prepare('SELECT user_id FROM medecins WHERE id = ?');
        $medecin->execute([$id]);
        $row = $medecin->fetch();
        if ($row) {
            $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
            return $stmt->execute([$row['user_id']]);
        }
        return false;
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM medecins')->fetchColumn();
    }

    /** Mapping numéro ISO du jour (1=lundi...7=dimanche) vers les abréviations utilisées en base */
    private const JOURS_MAP = [1 => 'Lun', 2 => 'Mar', 3 => 'Mer', 4 => 'Jeu', 5 => 'Ven', 6 => 'Sam', 7 => 'Dim'];

    public function isJourDisponible(array $medecin, string $date): bool
    {
        if (empty($medecin['jours_disponibles'])) return true;
        $jourAbbr = self::JOURS_MAP[(int)date('N', strtotime($date))] ?? '';
        $joursDispo = array_map('trim', explode(',', $medecin['jours_disponibles']));
        return in_array($jourAbbr, $joursDispo, true);
    }

    public function isHeureDisponible(array $medecin, string $heure): bool
    {
        $debut = substr($medecin['horaire_debut'] ?? '08:00:00', 0, 5);
        $fin = substr($medecin['horaire_fin'] ?? '18:00:00', 0, 5);
        $heure = substr($heure, 0, 5);
        return $heure >= $debut && $heure < $fin;
    }

    /**
     * Génère la liste des créneaux de 30 min disponibles pour un médecin à une date donnée,
     * en excluant les créneaux déjà réservés (passés en paramètre).
     */
    public function getAvailableSlots(array $medecin, string $date, array $heuresReservees = []): array
    {
        if (!$this->isJourDisponible($medecin, $date)) return [];

        $slots = [];
        $debut = substr($medecin['horaire_debut'] ?? '08:00:00', 0, 5);
        $fin = substr($medecin['horaire_fin'] ?? '18:00:00', 0, 5);
        $current = strtotime($date . ' ' . $debut);
        $end = strtotime($date . ' ' . $fin);
        $isToday = $date === date('Y-m-d');
        $now = time();

        while ($current < $end) {
            $slot = date('H:i', $current);
            $isPast = $isToday && $current <= $now;
            if (!in_array($slot, $heuresReservees, true) && !$isPast) {
                $slots[] = $slot;
            }
            $current += 1800; // +30 minutes
        }
        return $slots;
    }
}

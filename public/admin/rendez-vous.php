<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');
require_once __DIR__ . '/../../models/RendezVous.php';
require_once __DIR__ . '/../../models/Patient.php';
require_once __DIR__ . '/../../models/Medecin.php';

$pageTitle = 'Gestion des Rendez-vous';
$activeMenu = 'rendez-vous';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$rdvModel = new RendezVous();
$patientModel = new Patient();
$medecinModel = new Medecin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add' && verifyCsrf()) {
    $medecinId = (int)$_POST['medecin_id'];
    $dateRdv = clean($_POST['date_rdv']);
    $heureRdv = clean($_POST['heure_rdv']);
    $forcer = isset($_POST['forcer']);
    $medecin = $medecinModel->findById($medecinId);

    if (!$medecin) {
        setFlash('danger', 'Médecin introuvable.');
    } elseif ($rdvModel->isSlotTaken($medecinId, $dateRdv, $heureRdv)) {
        setFlash('danger', 'Ce créneau est déjà réservé pour ce médecin.');
    } elseif (!$forcer && !$medecinModel->isJourDisponible($medecin, $dateRdv)) {
        setFlash('warning', "Dr. {$medecin['prenom']} {$medecin['nom']} n'est normalement pas disponible ce jour-là (jours : {$medecin['jours_disponibles']}). Coche \"Forcer\" pour créer quand même.");
    } elseif (!$forcer && !$medecinModel->isHeureDisponible($medecin, $heureRdv)) {
        $h1 = substr($medecin['horaire_debut'], 0, 5); $h2 = substr($medecin['horaire_fin'], 0, 5);
        setFlash('warning', "Cet horaire est en dehors des heures habituelles ($h1 - $h2). Coche \"Forcer\" pour créer quand même.");
    } else {
        $rdvModel->create([
            'patient_id' => (int)$_POST['patient_id'], 'medecin_id' => $medecinId,
            'date_rdv' => $dateRdv, 'heure_rdv' => $heureRdv,
            'motif' => clean($_POST['motif']), 'statut' => $_POST['statut'] ?: 'en_attente',
        ]);
        setFlash('success', 'Rendez-vous créé avec succès.');
    }
    redirect('admin/rendez-vous.php');
}

if (isset($_GET['statut']) && isset($_GET['id'])) {
    $rdvModel->updateStatut((int)$_GET['id'], clean($_GET['statut']));
    setFlash('success', 'Statut du rendez-vous mis à jour.');
    redirect('admin/rendez-vous.php');
}

if (isset($_GET['delete'])) {
    $rdvModel->delete((int)$_GET['delete']);
    setFlash('success', 'Rendez-vous supprimé.');
    redirect('admin/rendez-vous.php');
}

$filtre = $_GET['filtre'] ?? '';
$search = clean($_GET['q'] ?? '');
$dateFiltre = clean($_GET['date_rdv'] ?? '');
$rdvs = ($search || $filtre || $dateFiltre) ? $rdvModel->searchAndFilter($search, $filtre, $dateFiltre) : $rdvModel->getAll();

$patients = $patientModel->getAllWithDetails();
$medecins = $medecinModel->getAllWithDetails();

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Rendez-vous (<?= count($rdvs) ?>)</h3>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('addModal').style.display='flex'"><i class="fa-solid fa-plus"></i> Nouveau rendez-vous</button>
    </div>

    <form method="GET" style="display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap; align-items:center;">
        <div class="input-wrap" style="max-width:240px; flex:1;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="q" class="form-control" placeholder="Rechercher un patient..." value="<?= clean($search) ?>">
        </div>
        <input type="date" name="date_rdv" class="form-control" style="max-width:170px; padding-left:12px;" value="<?= clean($dateFiltre) ?>">
        <select name="filtre" class="form-control" style="max-width:180px; padding-left:12px;">
            <option value="">Tous les statuts</option>
            <option value="en_attente" <?= $filtre === 'en_attente' ? 'selected' : '' ?>>En attente</option>
            <option value="confirme" <?= $filtre === 'confirme' ? 'selected' : '' ?>>Confirmés</option>
            <option value="termine" <?= $filtre === 'termine' ? 'selected' : '' ?>>Terminés</option>
            <option value="annule" <?= $filtre === 'annule' ? 'selected' : '' ?>>Annulés</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-filter"></i> Filtrer</button>
        <?php if ($search || $filtre || $dateFiltre): ?>
            <a href="<?= BASE_URL ?>/admin/rendez-vous.php" class="btn btn-outline btn-sm">Réinitialiser</a>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Patient</th><th>Médecin</th><th>Date</th><th>Heure</th><th>Motif</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($rdvs)): ?><tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun rendez-vous.</td></tr><?php endif; ?>
            <?php foreach ($rdvs as $r): ?>
                <tr>
                    <td><?= clean($r['patient_prenom'] . ' ' . $r['patient_nom']) ?></td>
                    <td>Dr. <?= clean($r['medecin_prenom'] . ' ' . $r['medecin_nom']) ?></td>
                    <td><?= formatDate($r['date_rdv']) ?></td>
                    <td><?= substr($r['heure_rdv'],0,5) ?></td>
                    <td><?= clean($r['motif'] ?: '-') ?></td>
                    <td><span class="badge <?= statutBadgeClass($r['statut']) ?>"><?= ucfirst(str_replace('_',' ',$r['statut'])) ?></span></td>
                    <td style="white-space:nowrap;">
                        <?php if ($r['statut'] === 'en_attente'): ?>
                            <a class="btn-icon" title="Confirmer" href="?statut=confirme&id=<?= $r['id'] ?>"><i class="fa-solid fa-check" style="color:var(--success);"></i></a>
                        <?php endif; ?>
                        <?php if (in_array($r['statut'], ['en_attente','confirme'])): ?>
                            <a class="btn-icon" title="Terminer" href="?statut=termine&id=<?= $r['id'] ?>"><i class="fa-solid fa-flag-checkered"></i></a>
                            <a class="btn-icon danger" title="Annuler" href="?statut=annule&id=<?= $r['id'] ?>"><i class="fa-solid fa-ban"></i></a>
                        <?php endif; ?>
                        <a class="btn-icon danger" title="Supprimer" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Supprimer ce rendez-vous ?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header"><h3>Nouveau rendez-vous</h3><span onclick="document.getElementById('addModal').style.display='none'">&times;</span></div>
        <form method="POST">
            <?= csrfField() ?><input type="hidden" name="action" value="add">
            <div class="form-grid">
                <div class="form-group"><label>Patient *</label>
                    <select name="patient_id" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($patients as $p): ?><option value="<?= $p['id'] ?>"><?= clean($p['prenom'].' '.$p['nom']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Médecin *</label>
                    <select name="medecin_id" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($medecins as $m): ?>
                            <option value="<?= $m['id'] ?>">Dr. <?= clean($m['prenom'].' '.$m['nom']) ?> (<?= clean($m['specialite_nom'] ?: '') ?>) — <?= substr($m['horaire_debut'],0,5) ?>-<?= substr($m['horaire_fin'],0,5) ?>, <?= clean($m['jours_disponibles']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Date *</label><input type="date" name="date_rdv" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Heure *</label><input type="time" name="heure_rdv" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Statut</label>
                    <select name="statut" class="form-control">
                        <option value="en_attente">En attente</option><option value="confirme">Confirmé</option>
                    </select>
                </div>
            </div>
            <div class="form-group"><label>Motif</label><input type="text" name="motif" class="form-control" style="padding-left:12px;"></div>
            <label style="display:flex; align-items:center; gap:8px; font-size:13.5px; color:var(--text-muted); margin-bottom:16px;">
                <input type="checkbox" name="forcer"> Forcer même en dehors des jours/horaires habituels du médecin
            </label>
            <button type="submit" class="btn btn-primary btn-block">Créer le rendez-vous</button>
        </form>
    </div>
</div>
<style>
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(12,35,64,0.5); align-items:center; justify-content:center; z-index:500; padding:20px; }
.modal-box { background:#fff; border-radius:var(--radius); width:100%; max-width:600px; max-height:90vh; overflow-y:auto; padding:26px; }
.modal-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
.modal-header span { cursor:pointer; font-size:22px; color:var(--text-muted); }
</style>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

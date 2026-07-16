<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('medecin');
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/DossierMedical.php';
require_once __DIR__ . '/../../models/RendezVous.php';

$pageTitle = 'Dossiers Médicaux';
$activeMenu = 'dossiers';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$medecinModel = new Medecin();
$dossierModel = new DossierMedical();
$rdvModel = new RendezVous();
$medecin = $medecinModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($medecin);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add' && verifyCsrf()) {
    $dossierModel->create([
        'patient_id' => (int)$_POST['patient_id'], 'medecin_id' => $medecin['id'],
        'rendez_vous_id' => $_POST['rendez_vous_id'] ?: null, 'date_consultation' => $_POST['date_consultation'] ?: date('Y-m-d'),
        'diagnostic' => clean($_POST['diagnostic']), 'traitement' => clean($_POST['traitement']),
        'ordonnance' => clean($_POST['ordonnance']), 'notes' => clean($_POST['notes']),
    ]);
    setFlash('success', 'Dossier médical créé avec succès.');
    redirect('medecin/dossiers.php');
}

$dossiers = $dossierModel->getByMedecin($medecin['id']);
if (!empty($_GET['patient_id'])) {
    $dossiers = array_values(array_filter($dossiers, fn($d) => (int)$d['patient_id'] === (int)$_GET['patient_id']));
}

$addForPatient = $_GET['add_for'] ?? null;
$addForRdv = $_GET['rdv'] ?? null;

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Dossiers médicaux (<?= count($dossiers) ?>)</h3>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('addModal').style.display='flex'"><i class="fa-solid fa-plus"></i> Nouveau dossier</button>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Patient</th><th>Date</th><th>Diagnostic</th><th>Traitement</th></tr></thead>
            <tbody>
            <?php if (empty($dossiers)): ?><tr><td colspan="4" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun dossier.</td></tr><?php endif; ?>
            <?php foreach ($dossiers as $d): ?>
                <tr>
                    <td><?= clean($d['patient_prenom'] . ' ' . $d['patient_nom']) ?></td>
                    <td><?= formatDate($d['date_consultation']) ?></td>
                    <td><?= clean(mb_strimwidth($d['diagnostic'] ?? '-', 0, 50, '...')) ?></td>
                    <td><?= clean(mb_strimwidth($d['traitement'] ?? '-', 0, 50, '...')) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="modal-overlay" style="<?= $addForPatient ? 'display:flex;' : '' ?>">
    <div class="modal-box">
        <div class="modal-header"><h3>Nouveau dossier médical</h3><span onclick="document.getElementById('addModal').style.display='none'">&times;</span></div>
        <form method="POST">
            <?= csrfField() ?><input type="hidden" name="action" value="add">
            <div class="form-group"><label>ID Patient *</label>
                <input type="number" name="patient_id" class="form-control" style="padding-left:12px;" value="<?= clean($addForPatient ?? '') ?>" required>
                <small style="color:var(--text-muted);">Voir la liste des patients pour récupérer l'ID.</small>
            </div>
            <input type="hidden" name="rendez_vous_id" value="<?= clean($addForRdv ?? '') ?>">
            <div class="form-group"><label>Date de consultation *</label><input type="date" name="date_consultation" class="form-control" style="padding-left:12px;" value="<?= date('Y-m-d') ?>" required></div>
            <div class="form-group"><label>Diagnostic</label><textarea name="diagnostic" class="form-control"></textarea></div>
            <div class="form-group"><label>Traitement</label><textarea name="traitement" class="form-control"></textarea></div>
            <div class="form-group"><label>Ordonnance</label><textarea name="ordonnance" class="form-control"></textarea></div>
            <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control"></textarea></div>
            <button type="submit" class="btn btn-primary btn-block">Enregistrer le dossier</button>
        </form>
    </div>
</div>
<style>
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(12,35,64,0.5); align-items:center; justify-content:center; z-index:500; padding:20px; }
.modal-box { background:#fff; border-radius:var(--radius); width:100%; max-width:560px; max-height:90vh; overflow-y:auto; padding:26px; }
.modal-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
.modal-header span { cursor:pointer; font-size:22px; color:var(--text-muted); }
</style>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

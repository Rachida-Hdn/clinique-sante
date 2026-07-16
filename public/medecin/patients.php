<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('medecin');
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/RendezVous.php';

$pageTitle = 'Mes Patients';
$activeMenu = 'patients';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$medecinModel = new Medecin();
$rdvModel = new RendezVous();
$medecin = $medecinModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($medecin);

$rdvs = $rdvModel->getByMedecin($medecin['id']);
$patientsUniques = [];
foreach ($rdvs as $r) {
    $patientsUniques[$r['patient_id']] = [
        'id' => $r['patient_id'], 'nom' => $r['patient_nom'], 'prenom' => $r['patient_prenom'],
        'telephone' => $r['patient_telephone'], 'dernier_rdv' => $r['date_rdv'],
    ];
}

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Patients suivis (<?= count($patientsUniques) ?>)</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Patient</th><th>Téléphone</th><th>Dernier rendez-vous</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($patientsUniques)): ?><tr><td colspan="4" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun patient pour le moment.</td></tr><?php endif; ?>
            <?php foreach ($patientsUniques as $p): ?>
                <tr>
                    <td><span class="table-avatar"><?= strtoupper(substr($p['prenom'],0,1).substr($p['nom'],0,1)) ?></span><?= clean($p['prenom'] . ' ' . $p['nom']) ?></td>
                    <td><?= clean($p['telephone'] ?: '-') ?></td>
                    <td><?= formatDate($p['dernier_rdv']) ?></td>
                    <td><a class="btn-icon" title="Voir dossiers" href="<?= BASE_URL ?>/medecin/dossiers.php?patient_id=<?= $p['id'] ?>"><i class="fa-solid fa-file-waveform"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

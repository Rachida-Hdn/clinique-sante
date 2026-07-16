<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('patient');
require_once __DIR__ . '/../../models/Patient.php';
require_once __DIR__ . '/../../models/RendezVous.php';
require_once __DIR__ . '/../../models/DossierMedical.php';
require_once __DIR__ . '/../../models/Facture.php';

$pageTitle = 'Tableau de bord';
$activeMenu = 'dashboard';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$patientModel = new Patient();
$rdvModel = new RendezVous();
$dossierModel = new DossierMedical();
$factureModel = new Facture();

$patient = $patientModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($patient);
$rdvs = $rdvModel->getByPatient($patient['id']);
$rdvAVenir = array_values(array_filter($rdvs, fn($r) => $r['date_rdv'] >= date('Y-m-d') && $r['statut'] !== 'annule'));
$dossiers = $dossierModel->getByPatient($patient['id']);
$factures = $factureModel->getByPatient($patient['id']);
$impayees = array_values(array_filter($factures, fn($f) => $f['statut'] === 'impayee'));

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue"><i class="fa-solid fa-calendar-check"></i></div><div><div class="stat-value"><?= count($rdvAVenir) ?></div><div class="stat-label">Rendez-vous à venir</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fa-solid fa-file-waveform"></i></div><div><div class="stat-value"><?= count($dossiers) ?></div><div class="stat-label">Dossiers médicaux</div></div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fa-solid fa-file-invoice-dollar"></i></div><div><div class="stat-value"><?= count($impayees) ?></div><div class="stat-label">Factures impayées</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fa-solid fa-calendar"></i></div><div><div class="stat-value"><?= count($rdvs) ?></div><div class="stat-label">Total rendez-vous</div></div></div>
</div>

<div class="panel">
    <div class="panel-header">
        <h3>Prochains rendez-vous</h3>
        <a href="<?= BASE_URL ?>/patient/rendez-vous.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Prendre RDV</a>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Médecin</th><th>Date</th><th>Heure</th><th>Statut</th></tr></thead>
            <tbody>
            <?php if (empty($rdvAVenir)): ?><tr><td colspan="4" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun rendez-vous à venir.</td></tr><?php endif; ?>
            <?php foreach (array_slice($rdvAVenir, 0, 5) as $r): ?>
                <tr>
                    <td>Dr. <?= clean($r['medecin_prenom'] . ' ' . $r['medecin_nom']) ?> (<?= clean($r['specialite_nom'] ?: '') ?>)</td>
                    <td><?= formatDate($r['date_rdv']) ?></td>
                    <td><?= substr($r['heure_rdv'],0,5) ?></td>
                    <td><span class="badge <?= statutBadgeClass($r['statut']) ?>"><?= ucfirst(str_replace('_',' ',$r['statut'])) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

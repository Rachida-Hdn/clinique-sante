<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('medecin');
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/RendezVous.php';
require_once __DIR__ . '/../../models/DossierMedical.php';

$pageTitle = 'Tableau de bord';
$activeMenu = 'dashboard';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$medecinModel = new Medecin();
$rdvModel = new RendezVous();
$dossierModel = new DossierMedical();

$medecin = $medecinModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($medecin);

$rdvs = $rdvModel->getByMedecin($medecin['id']);
$rdvToday = array_values(array_filter($rdvs, fn($r) => $r['date_rdv'] === date('Y-m-d') && $r['statut'] !== 'annule'));
$rdvEnAttente = array_values(array_filter($rdvs, fn($r) => $r['statut'] === 'en_attente'));
$dossiers = $dossierModel->getByMedecin($medecin['id']);

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue"><i class="fa-solid fa-calendar-day"></i></div><div><div class="stat-value"><?= count($rdvToday) ?></div><div class="stat-label">Rendez-vous aujourd'hui</div></div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fa-solid fa-clock"></i></div><div><div class="stat-value"><?= count($rdvEnAttente) ?></div><div class="stat-label">En attente de confirmation</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fa-solid fa-file-waveform"></i></div><div><div class="stat-value"><?= count($dossiers) ?></div><div class="stat-label">Dossiers créés</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fa-solid fa-calendar-check"></i></div><div><div class="stat-value"><?= count($rdvs) ?></div><div class="stat-label">Total rendez-vous</div></div></div>
</div>

<div class="panel">
    <div class="panel-header"><h3>Rendez-vous d'aujourd'hui</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Patient</th><th>Heure</th><th>Motif</th><th>Statut</th></tr></thead>
            <tbody>
            <?php if (empty($rdvToday)): ?><tr><td colspan="4" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun rendez-vous aujourd'hui.</td></tr><?php endif; ?>
            <?php foreach ($rdvToday as $r): ?>
                <tr>
                    <td><?= clean($r['patient_prenom'] . ' ' . $r['patient_nom']) ?></td>
                    <td><?= substr($r['heure_rdv'],0,5) ?></td>
                    <td><?= clean($r['motif'] ?: '-') ?></td>
                    <td><span class="badge <?= statutBadgeClass($r['statut']) ?>"><?= ucfirst(str_replace('_',' ',$r['statut'])) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

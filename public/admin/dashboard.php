<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');

require_once __DIR__ . '/../../models/Patient.php';
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/RendezVous.php';
require_once __DIR__ . '/../../models/Facture.php';

$pageTitle = 'Tableau de bord';
$activeMenu = 'dashboard';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$patientModel = new Patient();
$medecinModel = new Medecin();
$rdvModel = new RendezVous();
$factureModel = new Facture();

$nbPatients = $patientModel->count();
$nbMedecins = $medecinModel->count();
$nbRdvToday = $rdvModel->countToday();
$totalEncaisse = $factureModel->totalEncaisse();
$rdvUpcoming = $rdvModel->getUpcoming(6);
$revenueData = $factureModel->revenueParMois();

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-user-injured"></i></div>
        <div><div class="stat-value"><?= $nbPatients ?></div><div class="stat-label">Patients</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-user-doctor"></i></div>
        <div><div class="stat-value"><?= $nbMedecins ?></div><div class="stat-label">Médecins</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa-solid fa-calendar-day"></i></div>
        <div><div class="stat-value"><?= $nbRdvToday ?></div><div class="stat-label">Rendez-vous aujourd'hui</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa-solid fa-sack-dollar"></i></div>
        <div><div class="stat-value"><?= formatMontant($totalEncaisse) ?></div><div class="stat-label">Total encaissé</div></div>
    </div>
</div>

<div class="panel">
    <div class="panel-header"><h3>Revenus par mois</h3></div>
    <canvas id="revenueChart" height="90"></canvas>
</div>

<div class="panel">
    <div class="panel-header">
        <h3>Prochains rendez-vous</h3>
        <a href="<?= BASE_URL ?>/admin/rendez-vous.php" class="link" style="color:var(--primary); font-weight:600; font-size:13.5px;">Voir tout <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Patient</th><th>Médecin</th><th>Date</th><th>Heure</th><th>Statut</th></tr></thead>
            <tbody>
            <?php if (empty($rdvUpcoming)): ?>
                <tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun rendez-vous à venir.</td></tr>
            <?php endif; ?>
            <?php foreach ($rdvUpcoming as $rdv): ?>
                <tr>
                    <td><?= clean($rdv['patient_prenom'] . ' ' . $rdv['patient_nom']) ?></td>
                    <td>Dr. <?= clean($rdv['medecin_prenom'] . ' ' . $rdv['medecin_nom']) ?></td>
                    <td><?= formatDate($rdv['date_rdv']) ?></td>
                    <td><?= substr($rdv['heure_rdv'], 0, 5) ?></td>
                    <td><span class="badge <?= statutBadgeClass($rdv['statut']) ?>"><?= ucfirst(str_replace('_', ' ', $rdv['statut'])) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const revenueLabels = <?= json_encode(array_column($revenueData, 'mois')) ?>;
const revenueValues = <?= json_encode(array_map('floatval', array_column($revenueData, 'total'))) ?>;

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: revenueLabels,
        datasets: [{
            label: 'Revenus (DH)',
            data: revenueValues,
            backgroundColor: '#1868c1',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

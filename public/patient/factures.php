<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('patient');
require_once __DIR__ . '/../../models/Patient.php';
require_once __DIR__ . '/../../models/Facture.php';

$pageTitle = 'Mes Factures';
$activeMenu = 'factures';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$patientModel = new Patient();
$factureModel = new Facture();
$patient = $patientModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($patient);
$factures = $factureModel->getByPatient($patient['id']);

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Mes factures (<?= count($factures) ?>)</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>N° Facture</th><th>Description</th><th>Montant</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($factures)): ?><tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:24px;">Aucune facture.</td></tr><?php endif; ?>
            <?php foreach ($factures as $f): ?>
                <tr>
                    <td><?= clean($f['numero_facture']) ?></td>
                    <td><?= clean($f['description'] ?: '-') ?></td>
                    <td><?= formatMontant($f['montant']) ?></td>
                    <td><?= formatDate($f['date_facture']) ?></td>
                    <td><span class="badge <?= statutBadgeClass($f['statut']) ?>"><?= ucfirst($f['statut']) ?></span></td>
                    <td><a class="btn-icon" title="Télécharger PDF" href="<?= BASE_URL ?>/patient/facture-pdf.php?id=<?= $f['id'] ?>" target="_blank"><i class="fa-solid fa-file-pdf" style="color:var(--danger);"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

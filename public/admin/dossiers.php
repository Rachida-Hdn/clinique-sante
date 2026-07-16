<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');
require_once __DIR__ . '/../../models/DossierMedical.php';

$pageTitle = 'Dossiers Médicaux';
$activeMenu = 'dossiers';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$dossierModel = new DossierMedical();

if (isset($_GET['delete'])) {
    $dossierModel->delete((int)$_GET['delete']);
    setFlash('success', 'Dossier supprimé.');
    redirect('admin/dossiers.php');
}

$dossiers = $dossierModel->getAll();

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Dossiers médicaux (<?= count($dossiers) ?>)</h3></div>
    <p style="color:var(--text-muted); font-size:13.5px; margin-bottom:16px;">Les dossiers médicaux sont créés par les médecins après chaque consultation.</p>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Patient</th><th>Médecin</th><th>Date consultation</th><th>Diagnostic</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($dossiers)): ?><tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun dossier médical.</td></tr><?php endif; ?>
            <?php foreach ($dossiers as $d): ?>
                <tr>
                    <td><?= clean($d['patient_prenom'] . ' ' . $d['patient_nom']) ?></td>
                    <td>Dr. <?= clean($d['medecin_prenom'] . ' ' . $d['medecin_nom']) ?></td>
                    <td><?= formatDate($d['date_consultation']) ?></td>
                    <td><?= clean(mb_strimwidth($d['diagnostic'] ?? '-', 0, 60, '...')) ?></td>
                    <td>
                        <a class="btn-icon danger" title="Supprimer" href="?delete=<?= $d['id'] ?>" onclick="return confirm('Supprimer ce dossier ?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

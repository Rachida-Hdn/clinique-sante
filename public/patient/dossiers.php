<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('patient');
require_once __DIR__ . '/../../models/Patient.php';
require_once __DIR__ . '/../../models/DossierMedical.php';

$pageTitle = 'Mes Dossiers Médicaux';
$activeMenu = 'dossiers';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$patientModel = new Patient();
$dossierModel = new DossierMedical();
$patient = $patientModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($patient);
$dossiers = $dossierModel->getByPatient($patient['id']);

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Mes dossiers médicaux (<?= count($dossiers) ?>)</h3></div>

    <?php if (empty($dossiers)): ?>
        <p style="text-align:center; color:var(--text-muted); padding:24px;">Aucun dossier médical pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($dossiers as $d): ?>
        <div style="border:1px solid var(--border-color); border-radius:var(--radius); padding:20px; margin-bottom:16px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <strong style="color:var(--navy);">Consultation du <?= formatDate($d['date_consultation']) ?></strong>
                <span style="color:var(--text-muted); font-size:13.5px;">Dr. <?= clean($d['medecin_prenom'] . ' ' . $d['medecin_nom']) ?></span>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; font-size:14px;">
                <div><strong>Diagnostic :</strong><p style="color:var(--text-muted); margin-top:4px;"><?= clean($d['diagnostic'] ?: '-') ?></p></div>
                <div><strong>Traitement :</strong><p style="color:var(--text-muted); margin-top:4px;"><?= clean($d['traitement'] ?: '-') ?></p></div>
                <div><strong>Ordonnance :</strong><p style="color:var(--text-muted); margin-top:4px;"><?= clean($d['ordonnance'] ?: '-') ?></p></div>
                <div><strong>Notes :</strong><p style="color:var(--text-muted); margin-top:4px;"><?= clean($d['notes'] ?: '-') ?></p></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

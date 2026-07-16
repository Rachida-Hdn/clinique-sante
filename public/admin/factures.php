<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');
require_once __DIR__ . '/../../models/Facture.php';
require_once __DIR__ . '/../../models/Patient.php';

$pageTitle = 'Gestion des Factures';
$activeMenu = 'factures';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$factureModel = new Facture();
$patientModel = new Patient();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add' && verifyCsrf()) {
    $factureModel->create([
        'patient_id' => (int)$_POST['patient_id'], 'montant' => (float)$_POST['montant'],
        'description' => clean($_POST['description']), 'statut' => $_POST['statut'] ?: 'impayee',
        'date_facture' => $_POST['date_facture'] ?: date('Y-m-d'),
    ]);
    setFlash('success', 'Facture créée avec succès.');
    redirect('admin/factures.php');
}

if (isset($_GET['payer'])) {
    $factureModel->marquerPayee((int)$_GET['payer'], $_GET['mode'] ?? 'especes');
    setFlash('success', 'Facture marquée comme payée.');
    redirect('admin/factures.php');
}

if (isset($_GET['delete'])) {
    $factureModel->delete((int)$_GET['delete']);
    setFlash('success', 'Facture supprimée.');
    redirect('admin/factures.php');
}

$factures = $factureModel->getAll();
$patients = $patientModel->getAllWithDetails();
$totalPaye = $factureModel->totalEncaisse();
$totalImpaye = $factureModel->totalImpaye();

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="stats-grid" style="grid-template-columns:repeat(2,1fr);">
    <div class="stat-card"><div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div><div><div class="stat-value"><?= formatMontant($totalPaye) ?></div><div class="stat-label">Total encaissé</div></div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fa-solid fa-triangle-exclamation"></i></div><div><div class="stat-value"><?= formatMontant($totalImpaye) ?></div><div class="stat-label">Total impayé</div></div></div>
</div>

<div class="panel">
    <div class="panel-header">
        <h3>Factures (<?= count($factures) ?>)</h3>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('addModal').style.display='flex'"><i class="fa-solid fa-plus"></i> Nouvelle facture</button>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>N° Facture</th><th>Patient</th><th>Description</th><th>Montant</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($factures)): ?><tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:24px;">Aucune facture.</td></tr><?php endif; ?>
            <?php foreach ($factures as $f): ?>
                <tr>
                    <td><?= clean($f['numero_facture']) ?></td>
                    <td><?= clean($f['patient_prenom'] . ' ' . $f['patient_nom']) ?></td>
                    <td><?= clean($f['description'] ?: '-') ?></td>
                    <td><?= formatMontant($f['montant']) ?></td>
                    <td><?= formatDate($f['date_facture']) ?></td>
                    <td><span class="badge <?= statutBadgeClass($f['statut']) ?>"><?= ucfirst($f['statut']) ?></span></td>
                    <td style="white-space:nowrap;">
                        <a class="btn-icon" title="Télécharger PDF" href="<?= BASE_URL ?>/admin/facture-pdf.php?id=<?= $f['id'] ?>" target="_blank"><i class="fa-solid fa-file-pdf" style="color:var(--danger);"></i></a>
                        <?php if ($f['statut'] === 'impayee'): ?>
                            <a class="btn-icon" title="Marquer payée" href="?payer=<?= $f['id'] ?>&mode=especes"><i class="fa-solid fa-check" style="color:var(--success);"></i></a>
                        <?php endif; ?>
                        <a class="btn-icon danger" title="Supprimer" href="?delete=<?= $f['id'] ?>" onclick="return confirm('Supprimer cette facture ?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header"><h3>Nouvelle facture</h3><span onclick="document.getElementById('addModal').style.display='none'">&times;</span></div>
        <form method="POST">
            <?= csrfField() ?><input type="hidden" name="action" value="add">
            <div class="form-group"><label>Patient *</label>
                <select name="patient_id" class="form-control" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($patients as $p): ?><option value="<?= $p['id'] ?>"><?= clean($p['prenom'].' '.$p['nom']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="form-grid">
                <div class="form-group"><label>Montant (DH) *</label><input type="number" step="0.01" name="montant" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Date *</label><input type="date" name="date_facture" class="form-control" style="padding-left:12px;" value="<?= date('Y-m-d') ?>" required></div>
            </div>
            <div class="form-group"><label>Description</label><input type="text" name="description" class="form-control" style="padding-left:12px;" placeholder="Ex: Consultation générale"></div>
            <div class="form-group"><label>Statut</label>
                <select name="statut" class="form-control"><option value="impayee">Impayée</option><option value="payee">Payée</option></select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Créer la facture</button>
        </form>
    </div>
</div>
<style>
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(12,35,64,0.5); align-items:center; justify-content:center; z-index:500; padding:20px; }
.modal-box { background:#fff; border-radius:var(--radius); width:100%; max-width:520px; max-height:90vh; overflow-y:auto; padding:26px; }
.modal-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
.modal-header span { cursor:pointer; font-size:22px; color:var(--text-muted); }
</style>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('medecin');
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/RendezVous.php';

$pageTitle = 'Mes Rendez-vous';
$activeMenu = 'rendez-vous';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$medecinModel = new Medecin();
$rdvModel = new RendezVous();
$medecin = $medecinModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($medecin);

if (isset($_GET['statut']) && isset($_GET['id'])) {
    $rdv = $rdvModel->findById((int)$_GET['id']);
    if ($rdv && (int)$rdv['medecin_id'] === (int)$medecin['id']) {
        $rdvModel->updateStatut((int)$_GET['id'], clean($_GET['statut']));
        setFlash('success', 'Statut mis à jour.');
    }
    redirect('medecin/rendez-vous.php');
}

$rdvs = $rdvModel->getByMedecin($medecin['id']);

$dateFiltre = clean($_GET['date_rdv'] ?? '');
$statutFiltre = clean($_GET['statut_filtre'] ?? '');
if ($dateFiltre) $rdvs = array_values(array_filter($rdvs, fn($r) => $r['date_rdv'] === $dateFiltre));
if ($statutFiltre) $rdvs = array_values(array_filter($rdvs, fn($r) => $r['statut'] === $statutFiltre));

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Mes rendez-vous (<?= count($rdvs) ?>)</h3></div>

    <form method="GET" style="display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap;">
        <input type="date" name="date_rdv" class="form-control" style="max-width:170px; padding-left:12px;" value="<?= clean($dateFiltre) ?>">
        <select name="statut_filtre" class="form-control" style="max-width:180px; padding-left:12px;">
            <option value="">Tous les statuts</option>
            <option value="en_attente" <?= $statutFiltre === 'en_attente' ? 'selected' : '' ?>>En attente</option>
            <option value="confirme" <?= $statutFiltre === 'confirme' ? 'selected' : '' ?>>Confirmés</option>
            <option value="termine" <?= $statutFiltre === 'termine' ? 'selected' : '' ?>>Terminés</option>
            <option value="annule" <?= $statutFiltre === 'annule' ? 'selected' : '' ?>>Annulés</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-filter"></i> Filtrer</button>
        <?php if ($dateFiltre || $statutFiltre): ?>
            <a href="<?= BASE_URL ?>/medecin/rendez-vous.php" class="btn btn-outline btn-sm">Réinitialiser</a>
        <?php endif; ?>
    </form>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Patient</th><th>Téléphone</th><th>Date</th><th>Heure</th><th>Motif</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($rdvs)): ?><tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun rendez-vous.</td></tr><?php endif; ?>
            <?php foreach ($rdvs as $r): ?>
                <tr>
                    <td><?= clean($r['patient_prenom'] . ' ' . $r['patient_nom']) ?></td>
                    <td><?= clean($r['patient_telephone'] ?: '-') ?></td>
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
                        <?php if ($r['statut'] === 'termine'): ?>
                            <a class="btn-icon" title="Créer dossier" href="<?= BASE_URL ?>/medecin/dossiers.php?add_for=<?= $r['patient_id'] ?>&rdv=<?= $r['id'] ?>"><i class="fa-solid fa-file-medical"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

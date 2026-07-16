<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');
require_once __DIR__ . '/../../models/Specialite.php';

$pageTitle = 'Spécialités';
$activeMenu = 'specialites';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$specialiteModel = new Specialite();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    if (($_POST['action'] ?? '') === 'add') {
        $specialiteModel->create(clean($_POST['nom']), clean($_POST['icone']), clean($_POST['description']));
        setFlash('success', 'Spécialité ajoutée.');
    } elseif (($_POST['action'] ?? '') === 'edit') {
        $specialiteModel->update((int)$_POST['id'], clean($_POST['nom']), clean($_POST['icone']), clean($_POST['description']));
        setFlash('success', 'Spécialité mise à jour.');
    }
    redirect('admin/specialites.php');
}

if (isset($_GET['delete'])) {
    $specialiteModel->delete((int)$_GET['delete']);
    setFlash('success', 'Spécialité supprimée.');
    redirect('admin/specialites.php');
}

$specialites = $specialiteModel->getAll();

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Spécialités médicales</h3></div>
    <form method="POST" style="display:flex; gap:10px; margin-bottom:22px; flex-wrap:wrap;">
        <?= csrfField() ?><input type="hidden" name="action" value="add">
        <input type="text" name="nom" class="form-control" style="padding-left:12px; max-width:220px;" placeholder="Nom de la spécialité" required>
        <input type="text" name="icone" class="form-control" style="padding-left:12px; max-width:160px;" placeholder="Icône (ex: heart)">
        <input type="text" name="description" class="form-control" style="padding-left:12px; max-width:280px;" placeholder="Description">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Ajouter</button>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Nom</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($specialites as $s): ?>
                <tr>
                    <td><?= clean($s['nom']) ?></td>
                    <td><?= clean($s['description'] ?: '-') ?></td>
                    <td><a class="btn-icon danger" href="?delete=<?= $s['id'] ?>" onclick="return confirm('Supprimer ?')"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

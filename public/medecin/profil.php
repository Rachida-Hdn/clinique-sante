<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('medecin');
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/Specialite.php';

$pageTitle = 'Mon profil';
$activeMenu = 'profil';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$userModel = new User();
$medecinModel = new Medecin();
$specialiteModel = new Specialite();

$user = $userModel->findById((int)currentUser()['id']);
$medecin = $medecinModel->findByUserId($user['id']);
requireProfileOrLogout($medecin);
$specialites = $specialiteModel->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $userModel->updateProfile($user['id'], ['nom' => clean($_POST['nom']), 'prenom' => clean($_POST['prenom']), 'telephone' => clean($_POST['telephone'])]);
    $medecinModel->update($medecin['id'], [
        'specialite_id' => $_POST['specialite_id'] ?: null, 'num_ordre' => clean($_POST['num_ordre']),
        'description' => clean($_POST['description']), 'tarif_consultation' => $_POST['tarif_consultation'] ?: 200,
        'horaire_debut' => $_POST['horaire_debut'] ?: '09:00', 'horaire_fin' => $_POST['horaire_fin'] ?: '17:00',
    ]);
    $_SESSION['user']['nom'] = clean($_POST['nom']);
    $_SESSION['user']['prenom'] = clean($_POST['prenom']);
    setFlash('success', 'Profil mis à jour avec succès.');
    redirect('medecin/profil.php');
}

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel" style="max-width:620px;">
    <div class="panel-header"><h3>Mes informations</h3></div>
    <form method="POST">
        <?= csrfField() ?>
        <div class="form-grid">
            <div class="form-group"><label>Nom</label><input type="text" name="nom" class="form-control" style="padding-left:12px;" value="<?= clean($user['nom']) ?>" required></div>
            <div class="form-group"><label>Prénom</label><input type="text" name="prenom" class="form-control" style="padding-left:12px;" value="<?= clean($user['prenom']) ?>" required></div>
            <div class="form-group"><label>Téléphone</label><input type="text" name="telephone" class="form-control" style="padding-left:12px;" value="<?= clean($user['telephone']) ?>"></div>
            <div class="form-group"><label>Spécialité</label>
                <select name="specialite_id" class="form-control">
                    <?php foreach ($specialites as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= $s['id'] == $medecin['specialite_id'] ? 'selected' : '' ?>><?= clean($s['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>N° Ordre</label><input type="text" name="num_ordre" class="form-control" style="padding-left:12px;" value="<?= clean($medecin['num_ordre']) ?>"></div>
            <div class="form-group"><label>Tarif consultation (DH)</label><input type="number" step="0.01" name="tarif_consultation" class="form-control" style="padding-left:12px;" value="<?= clean($medecin['tarif_consultation']) ?>"></div>
            <div class="form-group"><label>Horaire début</label><input type="time" name="horaire_debut" class="form-control" style="padding-left:12px;" value="<?= substr($medecin['horaire_debut'],0,5) ?>"></div>
            <div class="form-group"><label>Horaire fin</label><input type="time" name="horaire_fin" class="form-control" style="padding-left:12px;" value="<?= substr($medecin['horaire_fin'],0,5) ?>"></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" class="form-control"><?= clean($medecin['description']) ?></textarea></div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

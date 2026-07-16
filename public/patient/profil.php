<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('patient');
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Patient.php';

$pageTitle = 'Mon profil';
$activeMenu = 'profil';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$userModel = new User();
$patientModel = new Patient();
$user = $userModel->findById((int)currentUser()['id']);
$patient = $patientModel->findByUserId($user['id']);
requireProfileOrLogout($patient);
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    if (($_POST['action'] ?? '') === 'update_profile') {
        $userModel->updateProfile($user['id'], ['nom' => clean($_POST['nom']), 'prenom' => clean($_POST['prenom']), 'telephone' => clean($_POST['telephone'])]);
        $patientModel->update($patient['id'], [
            'cin' => clean($_POST['cin']), 'date_naissance' => $_POST['date_naissance'] ?: null, 'sexe' => $_POST['sexe'] ?: null,
            'adresse' => clean($_POST['adresse']), 'ville' => clean($_POST['ville']), 'groupe_sanguin' => clean($_POST['groupe_sanguin']),
            'allergies' => clean($_POST['allergies']), 'antecedents' => clean($_POST['antecedents']), 'contact_urgence' => clean($_POST['contact_urgence']),
        ]);
        $_SESSION['user']['nom'] = clean($_POST['nom']);
        $_SESSION['user']['prenom'] = clean($_POST['prenom']);
        setFlash('success', 'Profil mis à jour avec succès.');
        redirect('patient/profil.php');
    } elseif (($_POST['action'] ?? '') === 'change_password') {
        if (!password_verify($_POST['current_password'], $user['password'])) {
            $error = 'Mot de passe actuel incorrect.';
        } elseif ($_POST['new_password'] !== $_POST['confirm_password']) {
            $error = 'Les nouveaux mots de passe ne correspondent pas.';
        } else {
            $userModel->changePassword($user['id'], $_POST['new_password']);
            setFlash('success', 'Mot de passe modifié avec succès.');
            redirect('patient/profil.php');
        }
    }
}

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel" style="max-width:640px;">
    <div class="panel-header"><h3>Mes informations</h3></div>
    <form method="POST">
        <?= csrfField() ?><input type="hidden" name="action" value="update_profile">
        <div class="form-grid">
            <div class="form-group"><label>Nom</label><input type="text" name="nom" class="form-control" style="padding-left:12px;" value="<?= clean($user['nom']) ?>" required></div>
            <div class="form-group"><label>Prénom</label><input type="text" name="prenom" class="form-control" style="padding-left:12px;" value="<?= clean($user['prenom']) ?>" required></div>
            <div class="form-group"><label>Téléphone</label><input type="text" name="telephone" class="form-control" style="padding-left:12px;" value="<?= clean($user['telephone']) ?>"></div>
            <div class="form-group"><label>CIN</label><input type="text" name="cin" class="form-control" style="padding-left:12px;" value="<?= clean($patient['cin']) ?>"></div>
            <div class="form-group"><label>Date de naissance</label><input type="date" name="date_naissance" class="form-control" style="padding-left:12px;" value="<?= clean($patient['date_naissance']) ?>"></div>
            <div class="form-group"><label>Sexe</label>
                <select name="sexe" class="form-control">
                    <option value="">--</option>
                    <option value="H" <?= $patient['sexe']==='H'?'selected':'' ?>>Homme</option>
                    <option value="F" <?= $patient['sexe']==='F'?'selected':'' ?>>Femme</option>
                </select>
            </div>
            <div class="form-group"><label>Groupe sanguin</label><input type="text" name="groupe_sanguin" class="form-control" style="padding-left:12px;" value="<?= clean($patient['groupe_sanguin']) ?>"></div>
            <div class="form-group"><label>Ville</label><input type="text" name="ville" class="form-control" style="padding-left:12px;" value="<?= clean($patient['ville']) ?>"></div>
            <div class="form-group"><label>Contact d'urgence</label><input type="text" name="contact_urgence" class="form-control" style="padding-left:12px;" value="<?= clean($patient['contact_urgence']) ?>"></div>
        </div>
        <div class="form-group"><label>Adresse</label><input type="text" name="adresse" class="form-control" style="padding-left:12px;" value="<?= clean($patient['adresse']) ?>"></div>
        <div class="form-group"><label>Allergies</label><textarea name="allergies" class="form-control"><?= clean($patient['allergies']) ?></textarea></div>
        <div class="form-group"><label>Antécédents médicaux</label><textarea name="antecedents" class="form-control"><?= clean($patient['antecedents']) ?></textarea></div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<div class="panel" style="max-width:640px;">
    <div class="panel-header"><h3>Changer le mot de passe</h3></div>
    <?php if ($error): ?><script>document.addEventListener('DOMContentLoaded', () => showToast('danger', <?= json_encode($error, JSON_UNESCAPED_UNICODE) ?>));</script><?php endif; ?>
    <form method="POST">
        <?= csrfField() ?><input type="hidden" name="action" value="change_password">
        <div class="form-group"><label>Mot de passe actuel</label><input type="password" name="current_password" class="form-control" style="padding-left:12px;" required></div>
        <div class="form-group"><label>Nouveau mot de passe</label><input type="password" name="new_password" class="form-control" style="padding-left:12px;" required></div>
        <div class="form-group"><label>Confirmer</label><input type="password" name="confirm_password" class="form-control" style="padding-left:12px;" required></div>
        <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

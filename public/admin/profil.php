<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');
require_once __DIR__ . '/../../models/User.php';

$pageTitle = 'Mon profil';
$activeMenu = 'profil';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$userModel = new User();
$user = $userModel->findById((int)currentUser()['id']);
requireProfileOrLogout($user);
$success = null; $error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    if (($_POST['action'] ?? '') === 'update_profile') {
        $userModel->updateProfile($user['id'], ['nom' => clean($_POST['nom']), 'prenom' => clean($_POST['prenom']), 'telephone' => clean($_POST['telephone'])]);
        $_SESSION['user']['nom'] = clean($_POST['nom']);
        $_SESSION['user']['prenom'] = clean($_POST['prenom']);
        setFlash('success', 'Profil mis à jour.');
        redirect('admin/profil.php');
    } elseif (($_POST['action'] ?? '') === 'change_password') {
        if (!password_verify($_POST['current_password'], $user['password'])) {
            $error = 'Mot de passe actuel incorrect.';
        } elseif ($_POST['new_password'] !== $_POST['confirm_password']) {
            $error = 'Les nouveaux mots de passe ne correspondent pas.';
        } elseif (strlen($_POST['new_password']) < 6) {
            $error = 'Le mot de passe doit contenir au moins 6 caractères.';
        } else {
            $userModel->changePassword($user['id'], $_POST['new_password']);
            setFlash('success', 'Mot de passe modifié avec succès.');
            redirect('admin/profil.php');
        }
    }
}

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel" style="max-width:560px;">
    <div class="panel-header"><h3>Informations personnelles</h3></div>
    <form method="POST">
        <?= csrfField() ?><input type="hidden" name="action" value="update_profile">
        <div class="form-grid">
            <div class="form-group"><label>Nom</label><input type="text" name="nom" class="form-control" style="padding-left:12px;" value="<?= clean($user['nom']) ?>" required></div>
            <div class="form-group"><label>Prénom</label><input type="text" name="prenom" class="form-control" style="padding-left:12px;" value="<?= clean($user['prenom']) ?>" required></div>
        </div>
        <div class="form-group"><label>Email</label><input type="email" class="form-control" style="padding-left:12px;" value="<?= clean($user['email']) ?>" disabled></div>
        <div class="form-group"><label>Téléphone</label><input type="text" name="telephone" class="form-control" style="padding-left:12px;" value="<?= clean($user['telephone']) ?>"></div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<div class="panel" style="max-width:560px;">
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

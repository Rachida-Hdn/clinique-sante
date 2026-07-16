<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/User.php';

$pageTitle = 'Réinitialiser le mot de passe';
$error = null;
$success = false;
$token = clean($_GET['token'] ?? $_POST['token'] ?? '');

$db = Database::getConnection();
$stmt = $db->prepare('SELECT * FROM users WHERE reset_token = ? AND reset_token_expire > NOW()');
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    $error = 'Ce lien de réinitialisation est invalide ou expiré.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($password !== $confirm) {
        $error = 'Les mots de passe ne correspondent pas.';
    } else {
        $userModel = new User();
        $userModel->changePassword((int)$user['id'], $password);
        $stmt = $db->prepare('UPDATE users SET reset_token = NULL, reset_token_expire = NULL WHERE id = ?');
        $stmt->execute([$user['id']]);
        $success = true;
    }
}

require_once __DIR__ . '/../partials/header.php';
?>
<section class="section" style="padding-top:60px;">
    <div class="container" style="max-width:460px;">
        <div style="background:#fff; border:1px solid var(--border-color); border-radius:var(--radius); box-shadow:var(--shadow); padding:36px;">
            <div style="text-align:center; margin-bottom:26px;">
                <span class="logo-icon" style="width:56px;height:56px;font-size:26px;margin:0 auto 14px;display:flex;"><i class="fa-solid fa-lock-open"></i></span>
                <h2 style="color:var(--navy);">Nouveau mot de passe</h2>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success">Votre mot de passe a été réinitialisé avec succès.</div>
                <a href="<?= BASE_URL ?>/auth/login.php" class="btn btn-primary btn-block">Se connecter</a>
            <?php elseif ($error && !$user): ?>
                <div class="alert alert-danger"><?= clean($error) ?></div>
                <a href="<?= BASE_URL ?>/auth/forgot-password.php" class="btn btn-primary btn-block">Demander un nouveau lien</a>
            <?php else: ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= clean($error) ?></div><?php endif; ?>
                <form method="POST" action="">
                    <?= csrfField() ?>
                    <input type="hidden" name="token" value="<?= clean($token) ?>">
                    <div class="form-group">
                        <label>Nouveau mot de passe</label>
                        <div class="input-wrap"><i class="fa-solid fa-lock"></i><input type="password" name="password" class="form-control" required></div>
                    </div>
                    <div class="form-group">
                        <label>Confirmer le mot de passe</label>
                        <div class="input-wrap"><i class="fa-solid fa-lock"></i><input type="password" name="confirm_password" class="form-control" required></div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Réinitialiser</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>

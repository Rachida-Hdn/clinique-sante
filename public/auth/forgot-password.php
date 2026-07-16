<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/User.php';

if (isLoggedIn()) {
    redirect(dashboardPathForRole(currentRole()));
}

$pageTitle = 'Mot de passe oublié';
$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $userModel = new User();
    $email = clean($_POST['email'] ?? '');
    $user = $userModel->findByEmail($email);

    // Par sécurité, on affiche toujours le même message (pas de fuite d'information sur les comptes existants)
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $db = Database::getConnection();
        $stmt = $db->prepare('UPDATE users SET reset_token = ?, reset_token_expire = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?');
        $stmt->execute([$token, $user['id']]);
        // NOTE: Dans un environnement de production, un email serait envoyé ici avec le lien de réinitialisation.
        // Pour ce PFE (environnement local XAMPP sans serveur SMTP), le lien est affiché directement.
        $resetLink = BASE_URL . '/auth/reset-password.php?token=' . $token;
        $message = "Un lien de réinitialisation a été généré. (Démo locale — lien : <a href='$resetLink'>Réinitialiser mon mot de passe</a>)";
    } else {
        $message = "Si un compte existe avec cet email, un lien de réinitialisation a été envoyé.";
    }
}

require_once __DIR__ . '/../partials/header.php';
?>
<section class="section" style="padding-top:60px;">
    <div class="container" style="max-width:460px;">
        <div style="background:#fff; border:1px solid var(--border-color); border-radius:var(--radius); box-shadow:var(--shadow); padding:36px;">
            <div style="text-align:center; margin-bottom:26px;">
                <span class="logo-icon" style="width:56px;height:56px;font-size:26px;margin:0 auto 14px;display:flex;"><i class="fa-solid fa-key"></i></span>
                <h2 style="color:var(--navy);">Mot de passe oublié</h2>
                <p style="color:var(--text-muted); font-size:14px;">Entrez votre email pour réinitialiser votre mot de passe</p>
            </div>
            <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
            <form method="POST" action="">
                <?= csrfField() ?>
                <div class="form-group">
                    <label>Adresse email</label>
                    <div class="input-wrap"><i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" class="form-control" placeholder="vous@exemple.com" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-paper-plane"></i> Envoyer le lien</button>
                <div class="form-footer-link"><a href="<?= BASE_URL ?>/auth/login.php">Retour à la connexion</a></div>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>

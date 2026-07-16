<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/User.php';

if (isLoggedIn()) {
    redirect(dashboardPathForRole(currentRole()));
}

$pageTitle = 'Connexion';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Session expirée, veuillez réessayer.';
    } else {
        $userModel = new User();
        $email = clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Veuillez remplir tous les champs.';
        } else {
            $user = $userModel->verifyPassword($email, $password);
            if ($user) {
                loginUser($user);
                setFlash('success', 'Bienvenue, ' . $user['prenom'] . ' !');
                redirect(dashboardPathForRole($user['role']));
            } else {
                $error = 'Email ou mot de passe incorrect, ou compte désactivé.';
            }
        }
    }
}

require_once __DIR__ . '/../partials/header.php';
?>

<section class="section" style="padding-top:60px;">
    <div class="container" style="max-width:460px;">
        <div style="background:#fff; border:1px solid var(--border-color); border-radius:var(--radius); box-shadow:var(--shadow); padding:36px;">
            <div style="text-align:center; margin-bottom:26px;">
                <span class="logo-icon" style="width:56px;height:56px;font-size:26px;margin:0 auto 14px;display:flex;">
                    <i class="fa-solid fa-heart-pulse"></i>
                </span>
                <h2 style="color:var(--navy);">Connexion</h2>
                <p style="color:var(--text-muted); font-size:14px;">Accédez à votre espace Clinique Santé</p>
            </div>

            <?php if ($error): ?>
                <script>document.addEventListener('DOMContentLoaded', () => showToast('danger', <?= json_encode($error, JSON_UNESCAPED_UNICODE) ?>));</script>
            <?php endif; ?>

            <form method="POST" action="">
                <?= csrfField() ?>
                <div class="form-group">
                    <label>Adresse email</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" class="form-control" placeholder="vous@exemple.com" required autofocus>
                    </div>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="********" required>
                    </div>
                </div>
                <div class="form-row-between">
                    <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
                    <a href="<?= BASE_URL ?>/auth/forgot-password.php">Mot de passe oublié ?</a>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-right-to-bracket"></i> Se connecter
                </button>
                <div class="form-footer-link">
                    Pas encore de compte ? <a href="<?= BASE_URL ?>/auth/register.php">Créer un compte</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

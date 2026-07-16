<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Patient.php';

if (isLoggedIn()) {
    redirect(dashboardPathForRole(currentRole()));
}

$pageTitle = 'Créer un compte';
$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $errors[] = 'Session expirée, veuillez réessayer.';
    } else {
        $old = $_POST;
        $userModel = new User();

        $nom = clean($_POST['nom'] ?? '');
        $prenom = clean($_POST['prenom'] ?? '');
        $email = clean($_POST['email'] ?? '');
        $telephone = clean($_POST['telephone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $dateNaissance = $_POST['date_naissance'] ?? null;
        $sexe = $_POST['sexe'] ?? null;

        if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
            $errors[] = 'Veuillez remplir tous les champs obligatoires.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'adresse email n'est pas valide.";
        }
        if (strlen($password) < 6) {
            $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }
        if ($userModel->emailExists($email)) {
            $errors[] = 'Cet email est déjà utilisé.';
        }

        if (empty($errors)) {
            $userId = $userModel->create([
                'nom' => $nom, 'prenom' => $prenom, 'email' => $email,
                'telephone' => $telephone, 'password' => $password, 'role' => 'patient',
            ]);

            $patientModel = new Patient();
            $patientModel->create($userId, [
                'date_naissance' => $dateNaissance ?: null,
                'sexe' => $sexe ?: null,
            ]);

            $user = $userModel->findById($userId);
            loginUser($user);
            setFlash('success', 'Compte créé avec succès. Bienvenue ' . $prenom . ' !');
            redirect('patient/dashboard.php');
        }
    }
}

require_once __DIR__ . '/../partials/header.php';
?>

<section class="section" style="padding-top:60px;">
    <div class="container" style="max-width:560px;">
        <div style="background:#fff; border:1px solid var(--border-color); border-radius:var(--radius); box-shadow:var(--shadow); padding:36px;">
            <div style="text-align:center; margin-bottom:26px;">
                <span class="logo-icon" style="width:56px;height:56px;font-size:26px;margin:0 auto 14px;display:flex;">
                    <i class="fa-solid fa-heart-pulse"></i>
                </span>
                <h2 style="color:var(--navy);">Créer un compte patient</h2>
                <p style="color:var(--text-muted); font-size:14px;">Rejoignez Clinique Santé en quelques secondes</p>
            </div>

            <?php if (!empty($errors)): ?>
                <script>
                document.addEventListener('DOMContentLoaded', () => {
                    <?php foreach ($errors as $i => $err): ?>
                    setTimeout(() => showToast('danger', <?= json_encode($err, JSON_UNESCAPED_UNICODE) ?>), <?= $i * 150 ?>);
                    <?php endforeach; ?>
                });
                </script>
            <?php endif; ?>

            <form method="POST" action="">
                <?= csrfField() ?>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label>Nom *</label>
                        <div class="input-wrap"><i class="fa-solid fa-user"></i>
                            <input type="text" name="nom" class="form-control" value="<?= clean($old['nom'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Prénom *</label>
                        <div class="input-wrap"><i class="fa-solid fa-user"></i>
                            <input type="text" name="prenom" class="form-control" value="<?= clean($old['prenom'] ?? '') ?>" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <div class="input-wrap"><i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" class="form-control" value="<?= clean($old['email'] ?? '') ?>" required>
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label>Téléphone</label>
                        <div class="input-wrap"><i class="fa-solid fa-phone"></i>
                            <input type="text" name="telephone" class="form-control" value="<?= clean($old['telephone'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Date de naissance</label>
                        <div class="input-wrap"><i class="fa-solid fa-cake-candles"></i>
                            <input type="date" name="date_naissance" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Sexe</label>
                    <select name="sexe" class="form-control" style="padding-left:12px;">
                        <option value="">-- Sélectionner --</option>
                        <option value="H">Homme</option>
                        <option value="F">Femme</option>
                    </select>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label>Mot de passe *</label>
                        <div class="input-wrap"><i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Confirmer *</label>
                        <div class="input-wrap"><i class="fa-solid fa-lock"></i>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-user-plus"></i> Créer mon compte
                </button>
                <div class="form-footer-link">
                    Vous avez déjà un compte ? <a href="<?= BASE_URL ?>/auth/login.php">Se connecter</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

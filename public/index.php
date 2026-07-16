<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Specialite.php';
require_once __DIR__ . '/../models/Medecin.php';
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../models/DossierMedical.php';
require_once __DIR__ . '/../models/Facture.php';

$pageTitle = 'Accueil';

// Traitement du formulaire "Espace Patient" (login rapide depuis la homepage)
$loginError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quick_login'])) {
    require_once __DIR__ . '/../models/User.php';
    if (!verifyCsrf()) {
        $loginError = 'Session expirée, veuillez réessayer.';
    } else {
        $userModel = new User();
        $email = clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = $userModel->verifyPassword($email, $password);
        if ($user) {
            loginUser($user);
            redirect(dashboardPathForRole($user['role']));
        } else {
            $loginError = 'Email ou mot de passe incorrect.';
        }
    }
}

$medecinModel = new Medecin();
$nbMedecins = $medecinModel->count();

// Statistiques pour la section "Nos chiffres" (100% dynamiques depuis MySQL)
$patientModel = new Patient();
$rdvModel = new RendezVous();
$dossierModel = new DossierMedical();
$factureModel = new Facture();
$specialiteModel2 = new Specialite();

$stats = [
    'patients'    => $patientModel->count(),
    'medecins'    => $nbMedecins,
    'rendez_vous' => $rdvModel->countTotal(),
    'specialites' => $specialiteModel2->count(),
    'dossiers'    => $dossierModel->countTotal(),
    'factures'    => $factureModel->countTotal(),
    'experience'  => ANNEES_EXPERIENCE,
];

require_once __DIR__ . '/partials/header.php';
?>

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="container">
        <div class="hero-text">
            <span class="eyebrow">Bienvenue à la</span>
            <h1>Bienvenue à la <br><span>Clinique Santé</span></h1>
            <p>Prenez rendez-vous en ligne, consultez vos dossiers médicaux et gérez vos factures facilement.</p>
            <div class="hero-buttons">
                <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-primary">
                    <i class="fa-solid fa-calendar-check"></i> Prendre rendez-vous
                </a>
                <a href="#services" class="btn btn-outline">
                    <i class="fa-solid fa-notes-medical"></i> Nos services
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-photo">
                <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=800&q=80" alt="Médecin Clinique Santé">
            </div>

            <div class="espace-patient">
                <h3><i class="fa-solid fa-user-shield" style="color:var(--primary);"></i> Espace Patient</h3>
                <p class="sub">Connectez-vous à votre espace personnel</p>

                <?php if ($loginError): ?>
                    <script>document.addEventListener('DOMContentLoaded', () => showToast('danger', <?= json_encode($loginError, JSON_UNESCAPED_UNICODE) ?>));</script>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/index.php">
                    <?= csrfField() ?>
                    <div class="form-group">
                        <label>Email ou téléphone</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="text" name="email" class="form-control" placeholder="Email ou téléphone" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Mot de passe</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                        </div>
                    </div>
                    <div class="form-row-between">
                        <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
                        <a href="<?= BASE_URL ?>/auth/forgot-password.php">Mot de passe oublié ?</a>
                    </div>
                    <button type="submit" name="quick_login" class="btn btn-primary btn-block">
                        <i class="fa-solid fa-right-to-bracket"></i> Se connecter
                    </button>
                    <div class="form-footer-link">
                        Vous n'avez pas de compte ? <a href="<?= BASE_URL ?>/auth/register.php">Créer un compte</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ============ NOS SERVICES ============ -->
<section class="section" id="services">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Nos services</span>
            <h2>Nos Services</h2>
            <p>Une gestion complète de votre parcours de soin, de la prise de rendez-vous au suivi de vos factures.</p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-user-injured"></i></div>
                <h3>Gestion des Patients</h3>
                <p>Consultez et mettez à jour vos informations personnelles en toute sécurité.</p>
                <a href="<?= BASE_URL ?>/auth/login.php" class="link">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-user-doctor"></i></div>
                <h3>Nos Médecins</h3>
                <p>Découvrez nos médecins spécialistes et leurs disponibilités (<?= $nbMedecins ?> médecins).</p>
                <a href="<?= BASE_URL ?>/medecins.php" class="link">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-calendar-days"></i></div>
                <h3>Rendez-vous</h3>
                <p>Prenez, modifiez ou annulez vos rendez-vous facilement en ligne.</p>
                <a href="<?= BASE_URL ?>/auth/login.php" class="link">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-file-waveform"></i></div>
                <h3>Dossiers Médicaux</h3>
                <p>Accédez à vos dossiers médicaux et résultats d'examens en ligne.</p>
                <a href="<?= BASE_URL ?>/auth/login.php" class="link">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h3>Factures</h3>
                <p>Consultez et téléchargez vos factures et paiements en ligne.</p>
                <a href="<?= BASE_URL ?>/auth/login.php" class="link">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ============ FEATURES BAR ============ -->
<section class="features-bar">
    <div class="container">
        <div class="feature-item">
            <div class="icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div><h4>Service Sécurisé</h4><p>Vos données sont protégées et confidentielles</p></div>
        </div>
        <div class="feature-item">
            <div class="icon"><i class="fa-solid fa-clock"></i></div>
            <div><h4>24/7 Disponible</h4><p>Accédez à votre espace à tout moment</p></div>
        </div>
        <div class="feature-item">
            <div class="icon"><i class="fa-solid fa-user-md"></i></div>
            <div><h4>Médecins Certifiés</h4><p>Une équipe de professionnels à votre service</p></div>
        </div>
        <div class="feature-item">
            <div class="icon"><i class="fa-solid fa-heart"></i></div>
            <div><h4>Soins de Qualité</h4><p>Votre bien-être, notre engagement quotidien</p></div>
        </div>
    </div>
</section>

<!-- ============ NOS CHIFFRES ============ -->
<section class="section stats-section">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">En chiffres</span>
            <h2>Nos Chiffres</h2>
            <p>Une clinique qui grandit chaque jour grâce à la confiance de ses patients et de son équipe médicale.</p>
        </div>

        <div class="stats-grid-cards">
            <div class="stat-card-big">
                <div class="stat-icon-big"><i class="fa-solid fa-user-injured"></i></div>
                <div class="stat-number-big"><span data-countup="<?= $stats['patients'] ?>">0</span></div>
                <div class="stat-label-big">Patients</div>
            </div>
            <div class="stat-card-big">
                <div class="stat-icon-big"><i class="fa-solid fa-user-doctor"></i></div>
                <div class="stat-number-big"><span data-countup="<?= $stats['medecins'] ?>">0</span></div>
                <div class="stat-label-big">Médecins</div>
            </div>
            <div class="stat-card-big">
                <div class="stat-icon-big"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="stat-number-big"><span data-countup="<?= $stats['rendez_vous'] ?>">0</span></div>
                <div class="stat-label-big">Rendez-vous</div>
            </div>
            <div class="stat-card-big">
                <div class="stat-icon-big"><i class="fa-solid fa-stethoscope"></i></div>
                <div class="stat-number-big"><span data-countup="<?= $stats['specialites'] ?>">0</span></div>
                <div class="stat-label-big">Spécialités</div>
            </div>
            <div class="stat-card-big">
                <div class="stat-icon-big"><i class="fa-solid fa-file-waveform"></i></div>
                <div class="stat-number-big"><span data-countup="<?= $stats['dossiers'] ?>">0</span></div>
                <div class="stat-label-big">Dossiers médicaux</div>
            </div>
            <div class="stat-card-big">
                <div class="stat-icon-big"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <div class="stat-number-big"><span data-countup="<?= $stats['factures'] ?>">0</span></div>
                <div class="stat-label-big">Factures émises</div>
            </div>
            <div class="stat-card-big">
                <div class="stat-icon-big"><i class="fa-solid fa-award"></i></div>
                <div class="stat-number-big"><span data-countup="<?= $stats['experience'] ?>">0</span><span class="stat-suffix">+</span></div>
                <div class="stat-label-big">Années d'expérience</div>
            </div>
        </div>
    </div>
</section>
<script src="<?= BASE_URL ?>/js/countup.js"></script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

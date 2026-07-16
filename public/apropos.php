<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Medecin.php';
require_once __DIR__ . '/../models/Patient.php';

$pageTitle = 'A propos';
$medecinModel = new Medecin();
$patientModel = new Patient();
$nbMedecins = $medecinModel->count();
$nbPatients = $patientModel->count();

require_once __DIR__ . '/partials/header.php';
?>

<section class="hero" style="padding:60px 0;">
    <div class="container" style="grid-template-columns:1fr;">
        <div class="hero-text" style="max-width:760px; margin:0 auto; text-align:center;">
            <span class="eyebrow">Qui sommes-nous</span>
            <h1>A propos de <span>Clinique Santé</span></h1>
            <p style="margin:0 auto 0;">Depuis plusieurs années, Clinique Santé accompagne ses patients avec une prise en charge médicale moderne, humaine et digitalisée. Notre plateforme facilite la prise de rendez-vous, le suivi des dossiers médicaux et la gestion des paiements, pour que vous puissiez vous concentrer sur l'essentiel : votre santé.</p>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="services-grid" style="grid-template-columns:repeat(3,1fr); margin-bottom:60px;">
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-bullseye"></i></div>
                <h3>Notre mission</h3>
                <p>Offrir un accès simple, rapide et sécurisé aux soins de santé pour tous nos patients.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-eye"></i></div>
                <h3>Notre vision</h3>
                <p>Devenir la référence régionale en gestion clinique digitale, alliant technologie et proximité humaine.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-heart-circle-check"></i></div>
                <h3>Nos valeurs</h3>
                <p>Confidentialité, rigueur médicale, écoute et excellence dans chaque interaction avec nos patients.</p>
            </div>
        </div>

        <div class="services-grid" style="grid-template-columns:repeat(3,1fr);">
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-user-doctor"></i></div>
                <h3><?= $nbMedecins ?> médecins</h3>
                <p>Une équipe pluridisciplinaire de médecins certifiés à votre écoute.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-user-injured"></i></div>
                <h3><?= $nbPatients ?> patients</h3>
                <p>Des patients qui nous font confiance pour le suivi de leur santé au quotidien.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-clock"></i></div>
                <h3>24/7 en ligne</h3>
                <p>Votre espace patient accessible à tout moment pour consulter vos informations.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? clean($pageTitle) . ' - ' : '' ?>Clinique Santé</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
<script src="<?= BASE_URL ?>/js/toast.js" defer></script>
</head>
<body>

<div class="topbar">
    <div class="container">
        <div class="topbar-left">
            <span><i class="fa-solid fa-phone"></i>+212 6 12 34 56 78</span>
            <span><i class="fa-solid fa-envelope"></i>contact@clinique-sante.ma</span>
        </div>
        <div class="topbar-right">
            <span style="margin-right:6px;">Suivez-nous</span>
            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#"><i class="fa-brands fa-twitter"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
    </div>
</div>

<nav class="navbar">
    <div class="container">
        <a href="<?= BASE_URL ?>/index.php" class="logo">
            <span class="logo-icon"><i class="fa-solid fa-heart-pulse"></i></span>
            <span>Clinique Santé<small>Votre santé, notre priorité</small></span>
        </a>
        <ul class="nav-links">
            <li><a href="<?= BASE_URL ?>/index.php" class="active">Accueil</a></li>
            <li><a href="<?= BASE_URL ?>/apropos.php">A propos</a></li>
            <li><a href="<?= BASE_URL ?>/index.php#services">Nos services</a></li>
            <li><a href="<?= BASE_URL ?>/medecins.php">Nos médecins</a></li>
            <li><a href="<?= BASE_URL ?>/faq.php">FAQ</a></li>
            <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
        </ul>
        <?php if (isLoggedIn()): ?>
            <a href="<?= BASE_URL ?>/<?= dashboardPathForRole(currentRole()) ?>" class="btn-connexion">
                <i class="fa-solid fa-user"></i> Mon espace
            </a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/auth/login.php" class="btn-connexion">
                <i class="fa-solid fa-user"></i> Se connecter
            </a>
        <?php endif; ?>
    </div>
</nav>
<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <script>window.serverFlash = <?= json_encode($flash, JSON_UNESCAPED_UNICODE) ?>;</script>
<?php endif; ?>

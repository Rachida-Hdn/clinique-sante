<?php
/**
 * En-tête commun pour les espaces connectés (admin, médecin, patient)
 * Variables attendues : $pageTitle, $activeMenu, $sidebarLinks
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? clean($pageTitle) . ' - ' : '' ?>Clinique Santé</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/dashboard.css">
<script src="<?= BASE_URL ?>/js/toast.js" defer></script>
</head>
<body class="dashboard-body">

<div class="dash-wrapper">
    <aside class="dash-sidebar">
        <a href="<?= BASE_URL ?>/index.php" class="dash-logo">
            <span class="logo-icon"><i class="fa-solid fa-heart-pulse"></i></span>
            <span>Clinique Santé</span>
        </a>
        <nav class="dash-nav">
            <?php foreach ($sidebarLinks as $link): ?>
                <a href="<?= BASE_URL . '/' . $link['url'] ?>" class="<?= ($activeMenu ?? '') === $link['key'] ? 'active' : '' ?>">
                    <i class="fa-solid <?= $link['icon'] ?>"></i> <span><?= $link['label'] ?></span>
                </a>
            <?php endforeach; ?>
            <a href="<?= BASE_URL ?>/auth/logout.php" class="logout-link">
                <i class="fa-solid fa-right-from-bracket"></i> <span>Déconnexion</span>
            </a>
        </nav>
    </aside>

    <div class="dash-main">
        <header class="dash-topbar">
            <button class="dash-burger" id="dashBurger"><i class="fa-solid fa-bars"></i></button>
            <h1><?= clean($pageTitle ?? '') ?></h1>
            <div class="dash-user">
                <span><?= clean(currentUser()['prenom'] . ' ' . currentUser()['nom']) ?></span>
                <div class="dash-avatar"><?= strtoupper(substr(currentUser()['prenom'], 0, 1) . substr(currentUser()['nom'], 0, 1)) ?></div>
            </div>
        </header>

        <main class="dash-content">
            <?php $flash = getFlash(); ?>
            <?php if ($flash): ?>
                <script>window.serverFlash = <?= json_encode($flash, JSON_UNESCAPED_UNICODE) ?>;</script>
            <?php endif; ?>

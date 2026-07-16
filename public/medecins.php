<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Medecin.php';
require_once __DIR__ . '/../models/Specialite.php';

$pageTitle = 'Nos Médecins';
$medecinModel = new Medecin();
$specialiteModel = new Specialite();

$specialiteFiltre = !empty($_GET['specialite_id']) ? (int)$_GET['specialite_id'] : null;
$medecins = $specialiteFiltre ? $medecinModel->searchAndFilter('', $specialiteFiltre) : $medecinModel->getAllWithDetails();
$specialites = $specialiteModel->getAll();

require_once __DIR__ . '/partials/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">L'équipe médicale</span>
            <h2>Nos Médecins</h2>
            <p>Une équipe de professionnels certifiés à votre écoute.</p>
        </div>

        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-bottom:36px;">
            <a href="<?= BASE_URL ?>/medecins.php" class="btn btn-sm <?= !$specialiteFiltre ? 'btn-primary' : 'btn-outline' ?>">Tous</a>
            <?php foreach ($specialites as $s): ?>
                <a href="?specialite_id=<?= $s['id'] ?>" class="btn btn-sm <?= $specialiteFiltre == $s['id'] ? 'btn-primary' : 'btn-outline' ?>"><?= clean($s['nom']) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="services-grid" style="grid-template-columns:repeat(3,1fr);">
            <?php foreach ($medecins as $m): ?>
                <?php if ($m['statut'] !== 'actif') continue; ?>
                <div class="service-card">
                    <div class="service-icon" style="width:76px;height:76px;border-radius:50%;font-size:28px;">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <h3>Dr. <?= clean($m['prenom'] . ' ' . $m['nom']) ?></h3>
                    <p><?= clean($m['specialite_nom'] ?: 'Médecine générale') ?><br><?= formatMontant($m['tarif_consultation']) ?> / consultation</p>
                    <a href="<?= BASE_URL ?>/auth/register.php" class="link">Prendre rendez-vous <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            <?php endforeach; ?>
            <?php if (empty($medecins)): ?>
                <p style="grid-column:1/-1; text-align:center; color:var(--text-muted);">Aucun médecin disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>

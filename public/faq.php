<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle = 'FAQ';

$faqs = [
    ['q' => 'Comment prendre un rendez-vous en ligne ?', 'a' => 'Créez un compte patient depuis la page d\'inscription, puis rendez-vous dans votre espace "Mes rendez-vous" pour choisir un médecin, une date et une heure. Votre demande sera confirmée par la clinique.'],
    ['q' => 'Comment consulter mon dossier médical ?', 'a' => 'Une fois connecté à votre espace patient, cliquez sur "Dossiers médicaux" dans le menu pour voir l\'historique de vos consultations, diagnostics et ordonnances.'],
    ['q' => 'Puis-je annuler un rendez-vous ?', 'a' => 'Oui, tant que le rendez-vous n\'a pas encore eu lieu, vous pouvez l\'annuler directement depuis la page "Mes rendez-vous" de votre espace patient.'],
    ['q' => 'Comment consulter et payer mes factures ?', 'a' => 'Toutes vos factures sont disponibles dans la section "Mes factures" de votre espace patient, avec leur statut (payée ou impayée).'],
    ['q' => 'Mes données médicales sont-elles sécurisées ?', 'a' => 'Oui, toutes les données sont protégées : mots de passe chiffrés, accès par rôle, et connexion sécurisée à votre espace personnel.'],
    ['q' => 'J\'ai oublié mon mot de passe, que faire ?', 'a' => 'Cliquez sur "Mot de passe oublié ?" sur la page de connexion et suivez les instructions pour le réinitialiser.'],
];

require_once __DIR__ . '/partials/header.php';
?>
<section class="section">
    <div class="container" style="max-width:820px;">
        <div class="section-title">
            <span class="eyebrow">Besoin d'aide</span>
            <h2>Questions fréquentes</h2>
            <p>Retrouvez les réponses aux questions les plus posées par nos patients.</p>
        </div>

        <div class="faq-list">
            <?php foreach ($faqs as $i => $faq): ?>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(<?= $i ?>)">
                        <span><?= clean($faq['q']) ?></span>
                        <i class="fa-solid fa-chevron-down" id="icon-<?= $i ?>"></i>
                    </button>
                    <div class="faq-answer" id="answer-<?= $i ?>"><?= clean($faq['a']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.faq-item { border: 1px solid var(--border-color); border-radius: var(--radius); margin-bottom: 14px; overflow: hidden; }
.faq-question { width: 100%; text-align: left; background: #fff; border: none; padding: 18px 22px; font-size: 15px; font-weight: 600; color: var(--navy); cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
.faq-question:hover { background: var(--primary-light); }
.faq-answer { max-height: 0; overflow: hidden; transition: all .25s ease; padding: 0 22px; color: var(--text-muted); font-size: 14px; }
.faq-answer.open { max-height: 300px; padding: 0 22px 18px; }
</style>
<script>
function toggleFaq(i) {
    const answer = document.getElementById('answer-' + i);
    const icon = document.getElementById('icon-' + i);
    const isOpen = answer.classList.contains('open');
    document.querySelectorAll('.faq-answer').forEach(el => el.classList.remove('open'));
    document.querySelectorAll('.faq-question i').forEach(el => el.style.transform = 'rotate(0deg)');
    if (!isOpen) {
        answer.classList.add('open');
        icon.style.transform = 'rotate(180deg)';
    }
}
</script>
<?php require_once __DIR__ . '/partials/footer.php'; ?>

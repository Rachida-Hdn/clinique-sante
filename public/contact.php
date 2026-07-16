<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle = 'Contact';
$sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    // NOTE: dans un environnement de production, un email serait envoyé ici (SMTP/PHPMailer).
    // Pour ce PFE, on confirme simplement la réception du message.
    $sent = true;
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Restons en contact</span>
            <h2>Contactez-nous</h2>
            <p>Une question, une remarque ? Notre équipe vous répond rapidement.</p>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1.3fr; gap:36px; align-items:start;">
            <div>
                <div class="service-card" style="text-align:left; margin-bottom:16px;">
                    <div class="service-icon"><i class="fa-solid fa-phone"></i></div>
                    <h3>Téléphone</h3>
                    <p>+212 6 12 34 56 78<br>Lun - Ven, 8h - 18h</p>
                </div>
                <div class="service-card" style="text-align:left; margin-bottom:16px;">
                    <div class="service-icon"><i class="fa-solid fa-envelope"></i></div>
                    <h3>Email</h3>
                    <p>contact@clinique-sante.ma</p>
                </div>
                <div class="service-card" style="text-align:left;">
                    <div class="service-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <h3>Adresse</h3>
                    <p>123, Avenue Mohammed V, Rabat, Maroc</p>
                </div>
            </div>

            <div style="background:#fff; border:1px solid var(--border-color); border-radius:var(--radius); box-shadow:var(--shadow); padding:32px;">
                <?php if ($sent): ?>
                    <script>document.addEventListener('DOMContentLoaded', () => showToast('success', 'Votre message a bien été reçu, notre équipe vous répondra très vite.'));</script>
                <?php endif; ?>
                <form method="POST" action="">
                    <?= csrfField() ?>
                    <div class="form-grid">
                        <div class="form-group"><label>Nom complet *</label><input type="text" name="nom" class="form-control" style="padding-left:12px;" required></div>
                        <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" style="padding-left:12px;" required></div>
                    </div>
                    <div class="form-group"><label>Sujet</label><input type="text" name="sujet" class="form-control" style="padding-left:12px;"></div>
                    <div class="form-group"><label>Message *</label><textarea name="message" class="form-control" style="min-height:130px;" required></textarea></div>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Envoyer le message</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>

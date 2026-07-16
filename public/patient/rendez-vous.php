<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('patient');
require_once __DIR__ . '/../../models/Patient.php';
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/RendezVous.php';
require_once __DIR__ . '/../../models/Specialite.php';

$pageTitle = 'Mes Rendez-vous';
$activeMenu = 'rendez-vous';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$patientModel = new Patient();
$medecinModel = new Medecin();
$rdvModel = new RendezVous();
$specialiteModel = new Specialite();

$patient = $patientModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($patient);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'book' && verifyCsrf()) {
    $medecinId = (int)$_POST['medecin_id'];
    $dateRdv = clean($_POST['date_rdv']);
    $heureRdv = clean($_POST['heure_rdv']);
    $medecin = $medecinModel->findById($medecinId);

    if (!$medecin) {
        setFlash('danger', 'Médecin introuvable.');
    } elseif ($dateRdv < date('Y-m-d')) {
        setFlash('danger', 'Impossible de réserver une date passée.');
    } elseif (!$medecinModel->isJourDisponible($medecin, $dateRdv)) {
        setFlash('danger', "Dr. {$medecin['prenom']} {$medecin['nom']} n'est pas disponible ce jour-là. Jours disponibles : {$medecin['jours_disponibles']}.");
    } elseif (!$medecinModel->isHeureDisponible($medecin, $heureRdv)) {
        $h1 = substr($medecin['horaire_debut'], 0, 5); $h2 = substr($medecin['horaire_fin'], 0, 5);
        setFlash('danger', "Cet horaire est en dehors des heures de consultation ($h1 - $h2).");
    } elseif ($rdvModel->isSlotTaken($medecinId, $dateRdv, $heureRdv)) {
        setFlash('danger', 'Ce créneau vient d\'être réservé, merci d\'en choisir un autre.');
    } else {
        $rdvModel->create([
            'patient_id' => $patient['id'], 'medecin_id' => $medecinId,
            'date_rdv' => $dateRdv, 'heure_rdv' => $heureRdv,
            'motif' => clean($_POST['motif']), 'statut' => 'en_attente',
        ]);
        setFlash('success', 'Votre demande de rendez-vous a été envoyée. Elle sera confirmée par la clinique.');
    }
    redirect('patient/rendez-vous.php');
}

if (isset($_GET['cancel'])) {
    $rdv = $rdvModel->findById((int)$_GET['cancel']);
    if ($rdv && (int)$rdv['patient_id'] === (int)$patient['id'] && $rdv['statut'] !== 'termine') {
        $rdvModel->updateStatut((int)$_GET['cancel'], 'annule');
        setFlash('success', 'Rendez-vous annulé.');
    }
    redirect('patient/rendez-vous.php');
}

$rdvs = $rdvModel->getByPatient($patient['id']);
$medecins = $medecinModel->getAllWithDetails();

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Prendre un nouveau rendez-vous</h3>
    </div>
    <form method="POST" id="bookingForm">
        <?= csrfField() ?><input type="hidden" name="action" value="book">
        <div class="form-grid">
            <div class="form-group"><label>Médecin *</label>
                <select name="medecin_id" id="medecin_id" class="form-control" required>
                    <option value="">-- Choisir un médecin --</option>
                    <?php foreach ($medecins as $m): ?>
                        <option value="<?= $m['id'] ?>">Dr. <?= clean($m['prenom'].' '.$m['nom']) ?> — <?= clean($m['specialite_nom'] ?: '') ?> (<?= formatMontant($m['tarif_consultation']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>Date *</label><input type="date" name="date_rdv" id="date_rdv" class="form-control" style="padding-left:12px;" min="<?= date('Y-m-d') ?>" required></div>
            <div class="form-group">
                <label>Heure *</label>
                <select name="heure_rdv" id="heure_rdv" class="form-control" required disabled>
                    <option value="">-- Choisir médecin + date d'abord --</option>
                </select>
                <small id="dispo-info" style="color:var(--text-muted); display:block; margin-top:6px;"></small>
            </div>
            <div class="form-group"><label>Motif de consultation</label><input type="text" name="motif" class="form-control" style="padding-left:12px;" placeholder="Ex: Consultation générale"></div>
        </div>
        <button type="submit" class="btn btn-primary" id="submitBooking" disabled><i class="fa-solid fa-calendar-plus"></i> Envoyer la demande</button>
    </form>
</div>

<script>
const medecinSelect = document.getElementById('medecin_id');
const dateInput = document.getElementById('date_rdv');
const heureSelect = document.getElementById('heure_rdv');
const dispoInfo = document.getElementById('dispo-info');
const submitBtn = document.getElementById('submitBooking');

async function loadSlots() {
    const medecinId = medecinSelect.value;
    const date = dateInput.value;
    heureSelect.innerHTML = '<option value="">Chargement...</option>';
    heureSelect.disabled = true;
    submitBtn.disabled = true;
    dispoInfo.textContent = '';

    if (!medecinId || !date) {
        heureSelect.innerHTML = '<option value="">-- Choisir médecin + date d\'abord --</option>';
        return;
    }

    try {
        const res = await fetch(`<?= BASE_URL ?>/patient/medecin-slots.php?medecin_id=${medecinId}&date=${date}`);
        const data = await res.json();

        if (data.error) {
            heureSelect.innerHTML = '<option value="">Aucun créneau</option>';
            dispoInfo.innerHTML = `<span style="color:var(--danger);"><i class="fa-solid fa-circle-exclamation"></i> ${data.error}</span>`;
            return;
        }

        if (data.slots.length === 0) {
            heureSelect.innerHTML = '<option value="">Aucun créneau disponible ce jour</option>';
            dispoInfo.innerHTML = `<span style="color:var(--warning);"><i class="fa-solid fa-triangle-exclamation"></i> Complet pour cette date. Horaires : ${data.horaire} (${data.jours_disponibles})</span>`;
            return;
        }

        heureSelect.innerHTML = '<option value="">-- Choisir une heure --</option>' +
            data.slots.map(s => `<option value="${s}">${s}</option>`).join('');
        heureSelect.disabled = false;
        submitBtn.disabled = false;
        dispoInfo.innerHTML = `<i class="fa-solid fa-circle-check" style="color:var(--success);"></i> ${data.slots.length} créneau(x) disponible(s) — Horaires : ${data.horaire} (${data.jours_disponibles})`;
    } catch (e) {
        heureSelect.innerHTML = '<option value="">Erreur de chargement</option>';
    }
}

medecinSelect.addEventListener('change', loadSlots);
dateInput.addEventListener('change', loadSlots);
heureSelect.addEventListener('change', () => { submitBtn.disabled = !heureSelect.value; });
</script>

<div class="panel">
    <div class="panel-header"><h3>Historique de mes rendez-vous (<?= count($rdvs) ?>)</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Médecin</th><th>Spécialité</th><th>Date</th><th>Heure</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($rdvs)): ?><tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun rendez-vous.</td></tr><?php endif; ?>
            <?php foreach ($rdvs as $r): ?>
                <tr>
                    <td>Dr. <?= clean($r['medecin_prenom'] . ' ' . $r['medecin_nom']) ?></td>
                    <td><?= clean($r['specialite_nom'] ?: '-') ?></td>
                    <td><?= formatDate($r['date_rdv']) ?></td>
                    <td><?= substr($r['heure_rdv'],0,5) ?></td>
                    <td><span class="badge <?= statutBadgeClass($r['statut']) ?>"><?= ucfirst(str_replace('_',' ',$r['statut'])) ?></span></td>
                    <td>
                        <?php if (in_array($r['statut'], ['en_attente','confirme']) && $r['date_rdv'] >= date('Y-m-d')): ?>
                            <a class="btn-icon danger" title="Annuler" href="?cancel=<?= $r['id'] ?>" onclick="return confirm('Annuler ce rendez-vous ?')"><i class="fa-solid fa-ban"></i></a>
                        <?php else: ?>-<?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

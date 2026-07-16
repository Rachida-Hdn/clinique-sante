<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');

$pageTitle = 'Calendrier des Rendez-vous';
$activeMenu = 'calendrier';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.21/index.global.min.css">

<div class="panel">
    <div class="calendar-legend">
        <span class="legend-item"><span class="legend-dot" style="background:#e2a03f;"></span> En attente</span>
        <span class="legend-item"><span class="legend-dot" style="background:#1f9d55;"></span> Confirmé</span>
        <span class="legend-item"><span class="legend-dot" style="background:#1868c1;"></span> Terminé</span>
        <span class="legend-item"><span class="legend-dot" style="background:#d64545;"></span> Annulé</span>
    </div>
    <div id="calendar"></div>
</div>

<!-- Modal détail RDV -->
<div class="event-modal-overlay" id="eventModal">
    <div class="event-modal-box">
        <div class="event-modal-header">
            <h3><i class="fa-solid fa-calendar-check"></i> Détail du rendez-vous</h3>
            <span onclick="document.getElementById('eventModal').style.display='none'">&times;</span>
        </div>
        <div class="event-detail-row"><i class="fa-solid fa-user-injured"></i><div><strong>Patient</strong><span id="ev-patient"></span></div></div>
        <div class="event-detail-row"><i class="fa-solid fa-user-doctor"></i><div><strong>Médecin</strong><span id="ev-medecin"></span></div></div>
        <div class="event-detail-row"><i class="fa-solid fa-stethoscope"></i><div><strong>Spécialité</strong><span id="ev-specialite"></span></div></div>
        <div class="event-detail-row"><i class="fa-solid fa-phone"></i><div><strong>Téléphone</strong><span id="ev-telephone"></span></div></div>
        <div class="event-detail-row"><i class="fa-solid fa-clock"></i><div><strong>Heure</strong><span id="ev-heure"></span></div></div>
        <div class="event-detail-row"><i class="fa-solid fa-notes-medical"></i><div><strong>Motif</strong><span id="ev-motif"></span></div></div>
        <div class="event-detail-row"><i class="fa-solid fa-circle-info"></i><div><strong>Statut</strong><span id="ev-statut"></span></div></div>
        <div class="event-modal-actions" id="ev-actions"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.21/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.21/locales/fr.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'fr',
        height: 'auto',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
        buttonText: { today: "Aujourd'hui", month: 'Mois', week: 'Semaine', day: 'Jour' },
        initialView: 'dayGridMonth',
        slotMinTime: '08:00:00',
        slotMaxTime: '20:00:00',
        events: '<?= BASE_URL ?>/admin/rdv-events.php',
        eventClick: function (info) {
            const p = info.event.extendedProps;
            document.getElementById('ev-patient').textContent = p.patient;
            document.getElementById('ev-medecin').textContent = p.medecin;
            document.getElementById('ev-specialite').textContent = p.specialite;
            document.getElementById('ev-telephone').textContent = p.telephone;
            document.getElementById('ev-heure').textContent = p.heure;
            document.getElementById('ev-motif').textContent = p.motif;

            const statutLabels = { en_attente: 'En attente', confirme: 'Confirmé', termine: 'Terminé', annule: 'Annulé' };
            const statutBadge = { en_attente: 'badge-warning', confirme: 'badge-success', termine: 'badge-info', annule: 'badge-danger' };
            document.getElementById('ev-statut').innerHTML = `<span class="badge ${statutBadge[p.statut]}">${statutLabels[p.statut]}</span>`;

            const id = info.event.id;
            let actions = '';
            if (p.statut === 'en_attente') {
                actions += `<a href="<?= BASE_URL ?>/admin/rendez-vous.php?statut=confirme&id=${id}" class="btn btn-primary btn-sm">Confirmer</a>`;
            }
            if (p.statut === 'en_attente' || p.statut === 'confirme') {
                actions += `<a href="<?= BASE_URL ?>/admin/rendez-vous.php?statut=termine&id=${id}" class="btn btn-outline btn-sm">Terminer</a>`;
                actions += `<a href="<?= BASE_URL ?>/admin/rendez-vous.php?statut=annule&id=${id}" class="btn btn-outline btn-sm" style="color:var(--danger); border-color:var(--danger);">Annuler</a>`;
            }
            document.getElementById('ev-actions').innerHTML = actions;
            document.getElementById('eventModal').style.display = 'flex';
        },
    });
    calendar.render();
});
</script>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>

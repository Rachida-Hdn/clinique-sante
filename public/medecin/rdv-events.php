<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('medecin');
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/RendezVous.php';

header('Content-Type: application/json; charset=utf-8');

$colors = [
    'en_attente' => '#e2a03f',
    'confirme'   => '#1f9d55',
    'termine'    => '#1868c1',
    'annule'     => '#d64545',
];

$medecinModel = new Medecin();
$rdvModel = new RendezVous();
$medecin = $medecinModel->findByUserId((int)currentUser()['id']);
$rdvs = $medecin ? $rdvModel->getByMedecin($medecin['id']) : [];

$events = array_map(function ($r) use ($colors) {
    $start = $r['date_rdv'] . 'T' . $r['heure_rdv'];
    $end = date('Y-m-d\TH:i:s', strtotime($start . ' +30 minutes'));
    return [
        'id'    => $r['id'],
        'title' => $r['patient_prenom'] . ' ' . $r['patient_nom'],
        'start' => $start,
        'end'   => $end,
        'color' => $colors[$r['statut']] ?? '#6b7688',
        'extendedProps' => [
            'patient'   => $r['patient_prenom'] . ' ' . $r['patient_nom'],
            'telephone' => $r['patient_telephone'] ?: '-',
            'motif'     => $r['motif'] ?: '-',
            'statut'    => $r['statut'],
            'heure'     => substr($r['heure_rdv'], 0, 5),
        ],
    ];
}, $rdvs);

echo json_encode($events, JSON_UNESCAPED_UNICODE);

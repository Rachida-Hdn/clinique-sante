<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('patient');
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/RendezVous.php';

header('Content-Type: application/json; charset=utf-8');

$medecinId = (int)($_GET['medecin_id'] ?? 0);
$date = clean($_GET['date'] ?? '');

if (!$medecinId || !$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    echo json_encode(['slots' => [], 'error' => 'Paramètres invalides']);
    exit;
}

$medecinModel = new Medecin();
$rdvModel = new RendezVous();

$medecin = $medecinModel->findById($medecinId);
if (!$medecin) {
    echo json_encode(['slots' => [], 'error' => 'Médecin introuvable']);
    exit;
}

if ($date < date('Y-m-d')) {
    echo json_encode(['slots' => [], 'error' => 'Date passée']);
    exit;
}

if (!$medecinModel->isJourDisponible($medecin, $date)) {
    echo json_encode(['slots' => [], 'error' => 'Le médecin n\'est pas disponible ce jour-là']);
    exit;
}

$heuresReservees = $rdvModel->getHeuresReservees($medecinId, $date);
$slots = $medecinModel->getAvailableSlots($medecin, $date, $heuresReservees);

echo json_encode([
    'slots' => $slots,
    'jours_disponibles' => $medecin['jours_disponibles'],
    'horaire' => substr($medecin['horaire_debut'], 0, 5) . ' - ' . substr($medecin['horaire_fin'], 0, 5),
]);

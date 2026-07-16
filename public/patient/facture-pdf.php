<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('patient');
require_once __DIR__ . '/../../models/Patient.php';
require_once __DIR__ . '/../../models/Facture.php';
require_once __DIR__ . '/../../includes/FactureInvoicePdf.php';

$patientModel = new Patient();
$factureModel = new Facture();
$patient = $patientModel->findByUserId((int)currentUser()['id']);
requireProfileOrLogout($patient);

$facture = $factureModel->findById((int)($_GET['id'] ?? 0));

if (!$facture || (int)$facture['patient_id'] !== (int)$patient['id']) {
    setFlash('danger', 'Facture introuvable.');
    redirect('patient/factures.php');
}

$pdf = new FactureInvoicePdf($facture);
$pdf->build();
$pdf->Output('I', $facture['numero_facture'] . '.pdf');

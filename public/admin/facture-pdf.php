<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');
require_once __DIR__ . '/../../models/Facture.php';
require_once __DIR__ . '/../../includes/FactureInvoicePdf.php';

$factureModel = new Facture();
$facture = $factureModel->findById((int)($_GET['id'] ?? 0));

if (!$facture) {
    setFlash('danger', 'Facture introuvable.');
    redirect('admin/factures.php');
}

$pdf = new FactureInvoicePdf($facture);
$pdf->build();
$pdf->Output('I', $facture['numero_facture'] . '.pdf');

<?php
require_once __DIR__ . '/../vendor/fpdf/fpdf.php';

/**
 * Génération de factures PDF pour Clinique Santé.
 * FPDF utilise l'encodage ISO-8859-1 en interne : toute chaîne UTF-8
 * doit passer par pdfText() avant d'être écrite dans le document.
 */
class FactureInvoicePdf extends FPDF
{
    private array $facture;

    public function __construct(array $facture)
    {
        parent::__construct('P', 'mm', 'A4');
        $this->facture = $facture;
        $this->SetMargins(18, 18, 18);
        $this->SetAutoPageBreak(true, 20);
    }

    private static function t(string $str): string
    {
        if (function_exists('mb_convert_encoding')) {
            return mb_convert_encoding($str, 'ISO-8859-1', 'UTF-8');
        }
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $str);
            if ($converted !== false) return $converted;
        }
        return $str;
    }

    public function Header(): void
    {
        // Bandeau bleu avec le nom de la clinique
        $this->SetFillColor(24, 104, 193);
        $this->Rect(0, 0, 210, 32, 'F');
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 20);
        $this->SetXY(18, 10);
        $this->Cell(0, 10, self::t('Clinique Santé'), 0, 1);
        $this->SetFont('Arial', '', 10);
        $this->SetXY(18, 20);
        $this->Cell(0, 6, self::t('123, Avenue Mohammed V, Rabat, Maroc  |  +212 6 12 34 56 78  |  contact@clinique-sante.ma'), 0, 1);
        $this->SetY(40);
        $this->SetTextColor(20, 30, 50);
    }

    public function Footer(): void
    {
        $this->SetY(-22);
        $this->SetDrawColor(220, 224, 232);
        $this->Line(18, $this->GetY(), 192, $this->GetY());
        $this->SetY(-18);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(140, 148, 165);
        $this->Cell(0, 6, self::t('Merci de votre confiance - Clinique Santé, votre santé, notre priorité.'), 0, 0, 'C');
    }

    public function build(): void
    {
        $f = $this->facture;
        $this->AddPage();

        // Titre + numéro
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(12, 35, 64);
        $this->Cell(100, 10, self::t('FACTURE'), 0, 0);
        $this->SetFont('Arial', '', 11);
        $this->Cell(0, 10, self::t('N° ' . $f['numero_facture']), 0, 1, 'R');
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(107, 118, 136);
        $this->Cell(100, 6, self::t('Date : ' . date('d/m/Y', strtotime($f['date_facture']))), 0, 0);
        $statutLabel = $f['statut'] === 'payee' ? 'PAYÉE' : ($f['statut'] === 'annulee' ? 'ANNULÉE' : 'IMPAYÉE');
        $this->Cell(0, 6, self::t('Statut : ' . $statutLabel), 0, 1, 'R');
        $this->Ln(8);

        // Bloc patient
        $this->SetFillColor(232, 241, 252);
        $this->SetTextColor(12, 35, 64);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(0, 8, self::t('  Facturé à'), 0, 1, 'L', true);
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 7, self::t('  ' . $f['patient_prenom'] . ' ' . $f['patient_nom']), 0, 1);
        $this->Cell(0, 7, self::t('  ' . ($f['patient_email'] ?? '')), 0, 1);
        $this->Ln(6);

        // Tableau détail
        $this->SetFillColor(24, 104, 193);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(140, 10, self::t('  Description'), 0, 0, 'L', true);
        $this->Cell(34, 10, self::t('Montant'), 0, 1, 'R', true);

        $this->SetTextColor(20, 30, 50);
        $this->SetFont('Arial', '', 10);
        $this->SetFillColor(247, 249, 252);
        $this->Cell(140, 10, self::t('  ' . ($f['description'] ?: 'Prestation médicale')), 'B', 0, 'L', true);
        $this->Cell(34, 10, self::t(number_format($f['montant'], 2, ',', ' ') . ' DH'), 'B', 1, 'R', true);

        $this->Ln(4);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(140, 10, self::t('Total'), 0, 0, 'R');
        $this->Cell(34, 10, self::t(number_format($f['montant'], 2, ',', ' ') . ' DH'), 0, 1, 'R');

        if (!empty($f['mode_paiement'])) {
            $this->Ln(4);
            $this->SetFont('Arial', '', 9);
            $this->SetTextColor(107, 118, 136);
            $modes = ['especes' => 'Espèces', 'carte' => 'Carte bancaire', 'virement' => 'Virement', 'assurance' => 'Assurance'];
            $this->Cell(0, 6, self::t('Mode de paiement : ' . ($modes[$f['mode_paiement']] ?? $f['mode_paiement'])), 0, 1, 'R');
        }
    }
}

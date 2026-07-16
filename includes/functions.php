<?php
/**
 * Fonctions utilitaires globales
 */

function clean($data): string
{
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function formatDate(?string $date, string $format = 'd/m/Y'): string
{
    if (empty($date) || $date === '0000-00-00') return '-';
    $d = new DateTime($date);
    return $d->format($format);
}

function formatMontant(float $montant): string
{
    return number_format($montant, 2, ',', ' ') . ' DH';
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function generateNumeroFacture(): string
{
    return 'FAC-' . date('Y') . '-' . str_pad((string)random_int(1, 99999), 5, '0', STR_PAD_LEFT);
}

function statutBadgeClass(string $statut): string
{
    return match ($statut) {
        'confirme', 'payee', 'actif' => 'badge-success',
        'en_attente', 'impayee' => 'badge-warning',
        'annule', 'annulee', 'inactif' => 'badge-danger',
        'termine' => 'badge-info',
        default => 'badge-secondary',
    };
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function verifyCsrf(): bool
{
    return isset($_POST['csrf_token']) && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

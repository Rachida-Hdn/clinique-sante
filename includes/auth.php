<?php
/**
 * Gestion de l'authentification et des accès par rôle
 */

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function currentRole(): ?string
{
    return $_SESSION['user']['role'] ?? null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('warning', 'Veuillez vous connecter pour accéder à cette page.');
        redirect('auth/login.php');
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if (currentRole() !== $role) {
        setFlash('danger', "Accès refusé : vous n'avez pas les droits nécessaires.");
        redirect('auth/login.php');
    }
}

function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user'] = [
        'id'     => $user['id'],
        'nom'    => $user['nom'],
        'prenom' => $user['prenom'],
        'email'  => $user['email'],
        'role'   => $user['role'],
        'photo'  => $user['photo'],
    ];
}

function logoutUser(): void
{
    $_SESSION = [];
    session_destroy();
}

function dashboardPathForRole(string $role): string
{
    return match ($role) {
        'admin'   => 'admin/dashboard.php',
        'medecin' => 'medecin/dashboard.php',
        'patient' => 'patient/dashboard.php',
        default   => 'auth/login.php',
    };
}

/**
 * Vérifie qu'un enregistrement lié à l'utilisateur (patient/médecin) existe bien.
 * S'il est introuvable (session obsolète après réimport de la base par ex.),
 * on déconnecte proprement l'utilisateur au lieu de laisser une erreur fatale.
 */
function requireProfileOrLogout($record): void
{
    if (!$record) {
        logoutUser();
        setFlash('danger', 'Votre session n\'est plus valide (profil introuvable). Merci de vous reconnecter.');
        redirect('auth/login.php');
    }
}

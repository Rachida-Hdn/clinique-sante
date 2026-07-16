<?php
/**
 * Configuration générale de l'application
 */
session_start();

define('BASE_URL', '/clinique-sante/public');
define('SITE_NAME', 'Clinique Santé');
define('UPLOAD_PATH', __DIR__ . '/../public/uploads/');
define('ANNEES_EXPERIENCE', 12); // Valeur configurable affichée dans la section "Nos chiffres" de la homepage

error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('Africa/Casablanca');

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

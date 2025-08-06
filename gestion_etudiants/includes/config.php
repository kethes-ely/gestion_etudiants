<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_etudiants');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuration de l'application
define('APP_NAME', 'Gestion Étudiants');
define('APP_URL', 'http://localhost/gestion_etudiants');
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Initialisation de la session
session_set_cookie_params([
    'lifetime' => SESSION_TIMEOUT,
    'path' => '/',
    'domain' => '',
    'secure' => false, // Mettre à true en production avec HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
?>

<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    // Supprimer la session de la base de données
    $conn = db_connect();
    $stmt = $conn->prepare("DELETE FROM sessions WHERE session_id = ?");
    $stmt->bind_param("s", session_id());
    $stmt->execute();
    $stmt->close();
    $conn->close();

    // Détruire la session
    $_SESSION = array();
    session_destroy();
}

redirect('index.php');
?>

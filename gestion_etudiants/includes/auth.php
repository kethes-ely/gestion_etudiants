<?php
require_once 'config.php';

function login($email, $password) {
    global $pdo;
    
    // Vérification des tentatives échouées
    $stmt = $pdo->prepare("SELECT * FROM login_attempts WHERE ip = ? AND timestamp > NOW() - INTERVAL ? SECOND");
    $stmt->execute([$_SERVER['REMOTE_ADDR'], LOCKOUT_TIME]);
    if ($stmt->rowCount() >= MAX_LOGIN_ATTEMPTS) {
        return "Trop de tentatives. Veuillez réessayer plus tard.";
    }

    // Récupération de l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        return true;
    } else {
        // Enregistrement de la tentative échouée
        $stmt = $pdo->prepare("INSERT INTO login_attempts (ip, email) VALUES (?, ?)");
        $stmt->execute([$_SERVER['REMOTE_ADDR'], $email]);
        return "Identifiants incorrects";
    }
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function logout() {
    session_unset();
    session_destroy();
}

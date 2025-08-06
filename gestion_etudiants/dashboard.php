<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$conn = db_connect();
$stmt = $conn->prepare("SELECT * FROM etudiants WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$etudiant = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-primary text-white py-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1><?= APP_NAME ?></h1>
                <div>
                    <span class="me-3"><?= $etudiant['prenom'] . ' ' . $etudiant['nom'] ?></span>
                    <a href="logout.php" class="btn btn-light">Déconnexion</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                Mes informations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                Emploi du temps
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                Notes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                Documents
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2>Tableau de bord</h2>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Informations personnelles</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 fw-bold">Matricule:</div>
                                    <div class="col-md-8"><?= $etudiant['matricule'] ?></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-4 fw-bold">Nom complet:</div>
                                    <div class="col-md-8"><?= $etudiant['prenom'] . ' ' . $etudiant['nom'] ?></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-4 fw-bold">Email:</div>
                                    <div class="col-md-8"><?= $etudiant['email'] ?></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-4 fw-bold">Filière:</div>
                                    <div class="col-md-8"><?= $etudiant['filiere'] ?></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-4 fw-bold">Niveau:</div>
                                    <div class="col-md-8"><?= $etudiant['niveau'] ?></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-4 fw-bold">Date d'inscription:</div>
                                    <div class="col-md-8"><?= date('d/m/Y', strtotime($etudiant['date_inscription'])) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">Notifications</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <strong>Rentrée académique</strong><br>
                                    La rentrée est prévue pour le 15 septembre 2025
                                </div>
                                <div class="alert alert-success">
                                    <strong>Paiement des frais</strong><br>
                                    Dernier délai: 30 septembre 2025
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Calendrier académique</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Événement</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Rentrée académique</td>
                                    <td>15/09/2025</td>
                                    <td><span class="badge bg-info">À venir</span></td>
                                </tr>
                                <tr>
                                    <td>Début des cours</td>
                                    <td>20/09/2025</td>
                                    <td><span class="badge bg-info">À venir</span></td>
                                </tr>
                                <tr>
                                    <td>1ère session d'examens</td>
                                    <td>15/12/2025</td>
                                    <td><span class="badge bg-info">À venir</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Accueil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-primary text-white py-4">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1><?= APP_NAME ?></h1>
                <div>
                    <a href="login.php" class="btn btn-light me-2">Connexion</a>
                    <a href="register.php" class="btn btn-outline-light">Inscription</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <section class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h2 class="card-title">Bienvenue sur la plateforme de gestion des étudiants</h2>
                        <p class="card-text">
                            Cette plateforme permet aux étudiants de s'inscrire, se connecter et gérer leurs informations académiques.
                        </p>
                        <div class="alert alert-info">
                            <h4>Informations importantes :</h4>
                            <ul>
                                <li>Période d'inscription : du 01/09 au 30/09</li>
                                <li>Documents requis : CNI, diplôme, photo</li>
                                <li>Frais d'inscription : 50 000 FCFA</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h3 class="mb-0">Accès rapide</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="login.php" class="text-decoration-none">Connexion étudiant</a>
                            </li>
                            <li class="list-group-item">
                                <a href="register.php" class="text-decoration-none">Nouvelle inscription</a>
                            </li>
                            <li class="list-group-item">
                                <a href="#" class="text-decoration-none">Calendrier académique</a>
                            </li>
                            <li class="list-group-item">
                                <a href="#" class="text-decoration-none">Programmes de formation</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Contacts</h5>
                    <p>Email: contact@universite.edu</p>
                    <p>Téléphone: +225 XX XX XX XX</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

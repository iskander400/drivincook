<?php
// Page d'inscription générale
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DrivnCook - Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>Inscription DrivnCook</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-center mb-4">Choisissez votre type d'inscription :</p>
                        
                        <div class="d-grid gap-3">
                            <a href="client/auth/register.blade.php" class="btn btn-primary">
                                Inscription Client
                                <br><small class="text-white-50">Pour commander vos plats</small>
                            </a>
                            
                            <a href="auth/register.blade.php" class="btn btn-success">
                                Inscription Franchise
                                <br><small class="text-white-50">Pour devenir franchisé</small>
                            </a>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="login.php" class="text-muted">Déjà inscrit ? Se connecter</a>
                            <br>
                            <a href="home.php" class="text-muted">← Retour à l'accueil</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
// Page d'accueil
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DrivnCook - Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="text-center">
            <h1>Bienvenue sur DrivnCook</h1>
            <p class="lead">Votre plateforme de gestion de franchise alimentaire</p>
            
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Clients</h5>
                            <p class="card-text">Accédez à votre espace client</p>
                            <a href="client/auth/login.blade.php" class="btn btn-primary">Connexion Client</a>
                            <a href="client/auth/register.blade.php" class="btn btn-outline-primary">Inscription Client</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Franchisés</h5>
                            <p class="card-text">Accédez à votre espace franchise</p>
                            <a href="auth/login.blade.php" class="btn btn-success">Connexion Franchise</a>
                            <a href="auth/register.blade.php" class="btn btn-outline-success">Inscription Franchise</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Administration</h5>
                            <p class="card-text">Accès administrateur</p>
                            <a href="/admin/login" class="btn btn-danger">Connexion Admin</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Commandez vos plats') - DrivnCook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-client {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%) !important;
        }
        .card-camion {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-camion:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .badge-ouvert {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
        }
        .badge-ferme {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
        }
        .plat-card {
            transition: all 0.3s ease;
        }
        .plat-card:hover {
            transform: scale(1.02);
        }
        .panier-floating {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }
        .distance-badge {
            background: linear-gradient(45deg, #3498db, #2980b9);
        }
        .map-container {
            height: 400px;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-client sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('client.home') }}">
                <i class="fas fa-truck"></i> DrivnCook
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarClient">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarClient">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('client.home') ? 'active' : '' }}" href="{{ route('client.home') }}">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('client.camions') ? 'active' : '' }}" href="{{ route('client.camions') }}">
                            <i class="fas fa-truck"></i> Camions
                        </a>
                    </li>
                </ul>
                
                <!-- Barre de recherche -->
                <form class="d-flex me-3" onsubmit="rechercherCamions(event)">
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Ville, quartier..." style="max-width: 200px;">
                        <button type="submit" class="btn btn-outline-light">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                
                <!-- Panier -->
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-light position-relative me-2" onclick="togglePanier()">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="panierCount" style="display: none;">
                            0
                        </span>
                    </button>
                    
                    <!-- Géolocalisation -->
                    <button class="btn btn-outline-light me-2" onclick="demanderGeolocalisation()" title="Localiser les camions près de moi">
                        <i class="fas fa-location-arrow"></i>
                    </button>
                    
                    <!-- Authentification -->
                    @auth('client')
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>{{ Auth::guard('client')->user()->prenom }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('client.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-2"></i>Mon espace
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('client.commandes') }}">
                                    <i class="fas fa-shopping-bag me-2"></i>Mes commandes
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('client.fidelite') }}">
                                    <i class="fas fa-gift me-2"></i>Ma fidélité
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('client.profil') }}">
                                    <i class="fas fa-user-cog me-2"></i>Mon profil
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('client.logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>Mon compte
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('client.login') }}">
                                    <i class="fas fa-sign-in-alt me-2"></i>Connexion
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('client.register') }}">
                                    <i class="fas fa-user-plus me-2"></i>Inscription
                                </a></li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="container-fluid py-4">
        <!-- Messages flash -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Panier flottant -->
    <div class="panier-floating" id="panierFloating" style="display: none;">
        <div class="card shadow-lg" style="width: 350px;">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>Mon panier
                </h6>
                <button class="btn btn-sm btn-outline-light" onclick="togglePanier()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="card-body" id="panierContent">
                <p class="text-muted text-center">Votre panier est vide</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        let panierVisible = false;
        let userLatitude = null;
        let userLongitude = null;

        // Charger le compteur du panier au chargement de la page
        $(document).ready(function() {
            chargerCompteurPanier();
        });

        function chargerCompteurPanier() {
            fetch('{{ route("client.panier.count") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('panierCount');
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'block';
                    } else {
                        badge.style.display = 'none';
                    }
                })
                .catch(error => console.error('Erreur compteur panier:', error));
        }

        function togglePanier() {
            const panier = document.getElementById('panierFloating');
            panierVisible = !panierVisible;
            
            if (panierVisible) {
                panier.style.display = 'block';
                chargerPanier();
            } else {
                panier.style.display = 'none';
            }
        }

        function chargerPanier() {
            window.location.href = '{{ route("client.panier.show") }}';
        }

        function ajouterAuPanier(platId, camionId) {
            const quantite = document.getElementById(`quantite_${platId}`)?.value || 1;
            const notes = document.getElementById(`notes_${platId}`)?.value || '';

            fetch('{{ route("client.panier.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    plat_id: platId,
                    camion_id: camionId,
                    quantite: parseInt(quantite),
                    notes_speciales: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour le compteur
                    chargerCompteurPanier();
                    
                    // Afficher un message de succès
                    showAlert('success', data.message);
                    
                    // Réinitialiser les champs
                    if (document.getElementById(`quantite_${platId}`)) {
                        document.getElementById(`quantite_${platId}`).value = 1;
                    }
                    if (document.getElementById(`notes_${platId}`)) {
                        document.getElementById(`notes_${platId}`).value = '';
                    }
                } else if (data.change_camion) {
                    if (confirm(data.error + ' Voulez-vous vider votre panier actuel ?')) {
                        viderPanier().then(() => {
                            ajouterAuPanier(platId, camionId);
                        });
                    }
                } else {
                    showAlert('error', data.error);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                showAlert('error', 'Une erreur est survenue');
            });
        }

        function viderPanier() {
            return fetch('{{ route("client.panier.clear") }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                chargerCompteurPanier();
                return data;
            });
        }

        function demanderGeolocalisation() {
            if (!navigator.geolocation) {
                showAlert('error', 'La géolocalisation n\'est pas supportée par votre navigateur');
                return;
            }

            const btn = event.target.closest('button');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    userLatitude = position.coords.latitude;
                    userLongitude = position.coords.longitude;
                    
                    // Recharger la page avec les coordonnées
                    const url = new URL(window.location);
                    url.searchParams.set('latitude', userLatitude);
                    url.searchParams.set('longitude', userLongitude);
                    window.location.href = url.toString();
                },
                function(error) {
                    btn.innerHTML = '<i class="fas fa-location-arrow"></i>';
                    btn.disabled = false;
                    showAlert('error', 'Impossible d\'obtenir votre position');
                }
            );
        }

        function rechercherCamions(event) {
            event.preventDefault();
            const search = document.getElementById('searchInput').value;
            if (search.trim()) {
                const url = new URL(window.location.origin + '{{ route("client.home") }}');
                url.searchParams.set('ville', search);
                window.location.href = url.toString();
            }
        }

        function showAlert(type, message) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
            
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 70px; right: 20px; z-index: 1060; max-width: 400px;" role="alert">
                    <i class="fas fa-${icon} me-2"></i>${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', alertHtml);
            
            // Auto-dismiss after 5 seconds
            setTimeout(() => {
                const alert = document.querySelector('.alert:last-of-type');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }
    </script>
    
    @yield('scripts')
</body>
</html>
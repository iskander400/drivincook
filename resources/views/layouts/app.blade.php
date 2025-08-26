<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DrivnCook - Votre cuisine à domicile')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: white;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        .btn-custom {
            background: #ff6b6b;
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background: #ff5252;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.3);
        }
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: none;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            color: #333;
        }
        .recipe-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: none;
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        .recipe-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #667eea !important;
        }
        .stats-section {
            background: #f8f9fa;
            padding: 5rem 0;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: #667eea;
            display: block;
        }
        .stat-label {
            font-size: 1.1rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }
        footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 1rem;
        }
        .content-section {
            padding: 5rem 0;
            min-height: 80vh;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('front.home') }}">
                <i class="fas fa-utensils me-2"></i>DrivnCook
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="{{ route('front.home') }}#accueil">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="{{ route('front.home') }}#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="{{ route('client.evenements.index') }}">
                            <i class="fas fa-calendar-alt me-1"></i>Événements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="{{ route('front.home') }}#recettes">Recettes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="{{ route('front.home') }}#contact">Contact</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold btn btn-outline-success ms-2 px-3" href="#" id="commanderDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-shopping-cart me-1"></i>Commander
                        </a>
                        <ul class="dropdown-menu">
                            @auth('client')
                                <li><a class="dropdown-item" href="{{ route('client.commande.etape1') }}">
                                    <i class="fas fa-utensils me-2"></i>Nouvelle commande
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('client.register') }}">
                                    <i class="fas fa-user-plus me-2"></i>S'inscrire pour commander
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('client.login') }}">
                                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endauth
                            <!-- <li><a class="dropdown-item" href="{{ route('client.camions') }}">
                                <i class="fas fa-search me-2"></i>Voir les camions
                            </a></li> -->
                        </ul>
                    </li>
                    @if(request()->routeIs('client.*'))
                    <li class="nav-item">
                        <button class="nav-link btn position-relative" onclick="togglePanier()">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="panierCount" style="display: none;">
                                0
                            </span>
                        </button>
                    </li>
                    @endif
                    
                    <!-- Sélecteur de langue -->
                    @include('components.language-selector-header')
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle btn btn-outline-primary ms-2 px-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            @auth('client')
                                <i class="fas fa-user me-1"></i>{{ Auth::guard('client')->user()->prenom }}
                            @else
                                Connexion
                            @endauth
                        </a>
                        <ul class="dropdown-menu">
                            @auth('client')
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
                            @else
                                <li><a class="dropdown-item" href="{{ route('client.register') }}">
                                    <i class="fas fa-user-plus me-2"></i>Inscription Client
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('client.login') }}">
                                    <i class="fas fa-sign-in-alt me-2"></i>Connexion Client
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('login') }}">
                                    <i class="fas fa-store me-2"></i>Espace Pro
                                </a></li>
                            @endauth
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="content-section">
        @if(session('success'))
            <div class="container">
                <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container">
                <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Panier flottant (uniquement sur les pages client) -->
    @if(request()->routeIs('client.*'))
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
        <div id="panierFloating" class="card shadow-lg" style="width: 350px; display: none;">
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
            <div class="card-footer">
                <a href="{{ route('client.panier.show') }}" class="btn btn-primary w-100">
                    <i class="fas fa-shopping-cart me-2"></i>Voir mon panier
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-utensils me-2"></i>DrivnCook</h5>
                    <p>Votre cuisine à domicile, des saveurs authentiques livrées avec passion.</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6>Contact</h6>
                    <p class="mb-1 text-white-50"><i class="fas fa-phone me-2"></i>01 23 45 67 89</p>
                    <p class="mb-1 text-white-50"><i class="fas fa-envelope me-2"></i>contact@drivncook.fr</p>
                    <p class="text-white-50"><i class="fas fa-map-marker-alt me-2"></i>123 Rue de la Cuisine, Paris</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6>Espace de gestion</h6>
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        <i class="fas fa-sign-in-alt me-2"></i>Connexion
                    </a>
                    <div class="mt-2">
                        <small>Accès Admin & Franchisés</small>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0 text-white-50">&copy; 2024 DrivnCook. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @if(request()->routeIs('client.*'))
    <script>
        let panierVisible = false;

        // Charger le compteur du panier au chargement de la page
        $(document).ready(function() {
            chargerCompteurPanier();
        });

        function chargerCompteurPanier() {
            fetch('{{ route("client.panier.count") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('panierCount');
                    if (badge && data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'block';
                    } else if (badge) {
                        badge.style.display = 'none';
                    }
                })
                .catch(error => console.error('Erreur compteur panier:', error));
        }

        function togglePanier() {
            const panier = document.getElementById('panierFloating');
            if (!panier) return;
            
            panierVisible = !panierVisible;
            panier.style.display = panierVisible ? 'block' : 'none';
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
                    chargerCompteurPanier();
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

        function showAlert(type, message) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
            
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 100px; right: 20px; z-index: 1060; max-width: 400px;" role="alert">
                    <i class="fas fa-${icon} me-2"></i>${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', alertHtml);
            
            setTimeout(() => {
                const alert = document.querySelector('.alert:last-of-type');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }

        function voirSurCarte(lat, lng, nom) {
            const url = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}&query_place_id=${encodeURIComponent(nom)}`;
            window.open(url, '_blank');
        }
    </script>
    @endif
    
    @yield('scripts')
</body>
</html>
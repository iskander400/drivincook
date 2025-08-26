<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Franchisé') - DrivnCook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-franchise {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }
        .sidebar-franchise {
            min-height: calc(100vh - 56px);
            background:rgb(70, 98, 180);
        }
        .sidebar-franchise .nav-link {
            color: #b8f5d1;
            border-radius: 0.35rem;
            margin: 0.1rem 0;
        }
        .sidebar-franchise .nav-link:hover, .sidebar-franchise .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,0.2);
        }
        .border-left-primary { border-left: .25rem solid #4e73df!important; }
        .border-left-success { border-left: .25rem solid #1cc88a!important; }
        .border-left-info { border-left: .25rem solid #36b9cc!important; }
        .border-left-warning { border-left: .25rem solid #f6c23e!important; }
        .border-left-danger { border-left: .25rem solid #e74a3b!important; }
        .text-gray-800 { color: #5a5c69!important; }
        .text-gray-300 { color: #dddfeb!important; }
        @yield('styles')
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-franchise">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('franchise.dashboard') }}">
                <i class="fas fa-store"></i> 
                @if(Auth::user()->franchise)
                    {{ Auth::user()->franchise->nom_entreprise }}
                @else
                    DrivnCook Franchise
                @endif
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> {{ Auth::user()->name }}
                    @if(Auth::user()->franchise && !Auth::user()->franchise->actif)
                        <span class="badge bg-warning ms-2">En attente</span>
                    @endif
                </span>
                <a href="{{ route('front.home') }}" class="btn btn-outline-light me-2 btn-sm">
                    <i class="fas fa-home"></i> Site public
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar-franchise py-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('franchise.dashboard') ? 'active' : '' }}" 
                           href="{{ route('franchise.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                    </li>
                    @if(Auth::user()->franchise && Auth::user()->franchise->actif)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.commandes.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.commandes.index') }}">
                                <i class="fas fa-shopping-cart"></i> Mes commandes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.ventes.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.ventes.index') }}">
                                <i class="fas fa-chart-line"></i> Mes ventes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.factures.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.factures.index') }}">
                                <i class="fas fa-file-invoice"></i> Mes factures
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.ratio.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.ratio.index') }}">
                                <i class="fas fa-percentage"></i> Ratio 80/20
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.rapports.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.rapports.index') }}">
                                <i class="fas fa-file-chart-column"></i> Rapports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.camions.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.camions.index') }}">
                                <i class="fas fa-truck"></i> Mes camions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.stock.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.stock.index') }}">
                                <i class="fas fa-warehouse"></i> Stock
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.menus.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.menus.index') }}">
                                <i class="fas fa-book"></i> Mes menus
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('franchise.commandes-clients.*') ? 'active' : '' }}" 
                               href="{{ route('franchise.commandes-clients.index') }}">
                                <i class="fas fa-users"></i> Commandes clients
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('franchise.profil.*') ? 'active' : '' }}" 
                           href="{{ route('franchise.profil.index') }}">
                            <i class="fas fa-user-cog"></i> Mon profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('franchise.support.*') ? 'active' : '' }}" 
                           href="{{ route('franchise.support.index') }}">
                            <i class="fas fa-question-circle"></i> Support
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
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

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('scripts')
</body>
</html>
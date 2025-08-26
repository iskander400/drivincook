<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration') - DrivnCook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: calc(100vh - 56px);
            background: #343a40;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            border-radius: 0.35rem;
            margin: 0.1rem 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background-color: #495057;
        }
        .border-left-primary { border-left: .25rem solid #4e73df!important; }
        .border-left-success { border-left: .25rem solid #1cc88a!important; }
        .border-left-info { border-left: .25rem solid #36b9cc!important; }
        .border-left-warning { border-left: .25rem solid #f6c23e!important; }
        .text-gray-800 { color: #5a5c69!important; }
        .text-gray-300 { color: #dddfeb!important; }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-utensils"></i> DrivnCook - Administration
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> {{ Auth::user()->name }}
                </span>
                <a href="{{ route('front.home') }}" class="btn btn-outline-light me-2">
                    <i class="fas fa-home"></i> Site public
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar py-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                           href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.franchises.index') || request()->routeIs('admin.franchises.show') || request()->routeIs('admin.franchises.edit') ? 'active' : '' }}" 
                           href="{{ route('admin.franchises.index') }}">
                            <i class="fas fa-store"></i> Franchises
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.franchises.pending') ? 'active' : '' }}" 
                           href="{{ route('admin.franchises.pending') }}">
                            <i class="fas fa-clock text-warning"></i> Demandes en attente
                            @php
                                $pendingCount = \App\Models\Franchise::where('status', 'pending')->count();
                            @endphp
                            @if($pendingCount > 0)
                                <span class="badge bg-warning text-dark ms-2">{{ $pendingCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.camions.*') ? 'active' : '' }}" 
                           href="{{ route('admin.camions.index') }}">
                            <i class="fas fa-truck"></i> Parc de camions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.signalements.*') ? 'active' : '' }}" 
                           href="{{ route('admin.signalements.index') }}">
                            <i class="fas fa-exclamation-triangle text-warning"></i> Signalements pannes
                            @php
                                $signalementsPendingCount = \App\Models\SignalementPanne::whereIn('statut', ['en_attente', 'en_cours'])->count();
                            @endphp
                            @if($signalementsPendingCount > 0)
                                <span class="badge bg-danger ms-2">{{ $signalementsPendingCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.maintenances.*') ? 'active' : '' }}" 
                           href="{{ route('admin.maintenances.index') }}">
                            <i class="fas fa-tools text-info"></i> Maintenances
                            @php
                                $maintenancesPendingCount = \App\Models\MaintenanceCamion::whereIn('statut', ['planifiee', 'en_cours'])->count();
                            @endphp
                            @if($maintenancesPendingCount > 0)
                                <span class="badge bg-info ms-2">{{ $maintenancesPendingCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.entrepots.*') ? 'active' : '' }}" 
                           href="{{ route('admin.entrepots.index') }}">
                            <i class="fas fa-warehouse"></i> Entrepôts
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.produits.*') ? 'active' : '' }}" 
                           href="{{ route('admin.produits.index') }}">
                            <i class="fas fa-box"></i> Produits
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.commandes.*') ? 'active' : '' }}" 
                           href="{{ route('admin.commandes.index') }}">
                            <i class="fas fa-shopping-cart"></i> Commandes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.factures.*') ? 'active' : '' }}" 
                           href="{{ route('admin.factures.index') }}">
                            <i class="fas fa-file-invoice"></i> Factures
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.ventes.*') ? 'active' : '' }}" 
                           href="{{ route('admin.ventes.index') }}">
                            <i class="fas fa-chart-line"></i> Ventes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.rapports.*') ? 'active' : '' }}" 
                           href="{{ route('admin.rapports.index') }}">
                            <i class="fas fa-file-pdf"></i> Rapports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.newsletters.*') ? 'active' : '' }}" 
                           href="{{ route('admin.newsletters.index') }}">
                            <i class="fas fa-envelope"></i> Newsletters
                            @php
                                $newslettersPlanifiees = \App\Models\Newsletter::where('statut', 'plannifiee')->count();
                            @endphp
                            @if($newslettersPlanifiees > 0)
                                <span class="badge bg-warning text-dark ms-2">{{ $newslettersPlanifiees }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.evenements.*') ? 'active' : '' }}" 
                           href="{{ route('admin.evenements.index') }}">
                            <i class="fas fa-calendar-alt text-primary"></i> Événements
                            @php
                                $evenementsPlanifies = \App\Models\Evenement::where('statut', 'planifie')->count();
                                $evenementsEnCours = \App\Models\Evenement::where('statut', 'en_cours')->count();
                            @endphp
                            @if($evenementsPlanifies > 0)
                                <span class="badge bg-info ms-2">{{ $evenementsPlanifies }}</span>
                            @endif
                            @if($evenementsEnCours > 0)
                                <span class="badge bg-success ms-1">{{ $evenementsEnCours }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" 
                           href="{{ route('admin.users.index') }}">
                            <i class="fas fa-user-shield text-warning"></i> Administrateurs
                            @php
                                $totalAdmins = \App\Models\User::where('type', 'admin')->count();
                            @endphp
                            @if($totalAdmins > 1)
                                <span class="badge bg-secondary ms-2">{{ $totalAdmins }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
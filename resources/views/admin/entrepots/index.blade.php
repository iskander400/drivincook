@extends('layouts.admin')

@section('title', 'Gestion des entrepôts')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion des entrepôts</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.entrepots.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter un entrepôt
            </a>
        </div>
    </div>

    <!-- Statistiques générales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total entrepôts
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-warehouse fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Entrepôts actifs
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['actifs'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Stock total
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_stocks'] ?? 0) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Alertes stock
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['alertes'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages de succès/erreur -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Liste des entrepôts -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des entrepôts</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Adresse</th>
                            <th>Ville</th>
                            <th>Téléphone</th>
                            <th>Stocks</th>
                            <th>Franchises</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entrepots ?? [] as $entrepot)
                            <tr>
                                <td class="font-weight-bold">{{ $entrepot->nom }}</td>
                                <td>{{ $entrepot->adresse }}</td>
                                <td>{{ $entrepot->ville }} ({{ $entrepot->code_postal }})</td>
                                <td>{{ $entrepot->telephone ?? 'N/A' }}</td>
                                <td class="text-center">
                                    @if($entrepot->stocks_count > 0)
                                        <a href="{{ route('admin.entrepots.stocks', $entrepot) }}" class="badge bg-info text-decoration-none">
                                            {{ $entrepot->stocks_count }} produits
                                        </a>
                                    @else
                                        <span class="badge bg-secondary">Aucun stock</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($entrepot->franchises_count > 0)
                                        <span class="badge bg-success">{{ $entrepot->franchises_count }} franchises</span>
                                    @else
                                        <span class="badge bg-light text-dark">0 franchise</span>
                                    @endif
                                </td>
                                <td>
                                    @if($entrepot->actif)
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-danger">Inactif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.entrepots.show', $entrepot) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.entrepots.edit', $entrepot) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.entrepots.stocks', $entrepot) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-boxes"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-warehouse fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun entrepôt trouvé</p>
                                    <a href="{{ route('admin.entrepots.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Créer le premier entrepôt
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
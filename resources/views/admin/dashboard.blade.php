@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tableau de bord</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <!-- <button type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-download"></i> Exporter
                </button> -->
            </div>
        </div>
    </div>

    <!-- Statistiques principales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Franchises actives
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total_franchises'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-store fa-2x text-gray-300"></i>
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
                                Demandes en attente
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['franchises_en_attente'] }}</div>
                            @if($stats['franchises_en_attente'] > 0)
                                <div class="text-xs text-muted">
                                    <a href="{{ route('admin.franchises.pending') }}" class="text-warning">Voir les demandes</a>
                                </div>
                            @endif
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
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
                                Commandes en attente
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['commandes_en_attente'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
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
                                CA Mensuel
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['ca_mensuel'], 2) }}€</div>
                            <div class="text-xs text-muted">
                                Commission: {{ number_format($stats['commission_mensuelle'], 2) }}€
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Stocks en alerte -->
        <div class="col-xl-6 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Stocks en alerte</h6>
                    <a href="{{ route('admin.produits.index') }}" class="btn btn-sm btn-primary">Voir tout</a>
                </div>
                <div class="card-body">
                    @if($stocks_alerte->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Entrepôt</th>
                                        <th>Stock</th>
                                        <th>Seuil</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stocks_alerte as $stock)
                                    <tr>
                                        <td>{{ $stock->produit->nom }}</td>
                                        <td>{{ $stock->entrepot->nom }}</td>
                                        <td>
                                            <span class="badge bg-danger">{{ $stock->quantite_disponible }}</span>
                                        </td>
                                        <td>{{ $stock->seuil_alerte }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-check-circle fa-2x mb-3"></i>
                            <p>Aucun stock en alerte</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Camions à réviser -->
        <div class="col-xl-6 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Maintenance camions</h6>
                    <a href="{{ route('admin.camions.index') }}" class="btn btn-sm btn-primary">Voir tout</a>
                </div>
                <div class="card-body">
                    @if($camions_maintenance->count() > 0)
                        @foreach($camions_maintenance as $camion)
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <i class="fas fa-truck fa-lg text-warning"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">{{ $camion->numero_plaque }}</div>
                                <div class="text-muted small">
                                    {{ $camion->marque }} {{ $camion->modele }} - 
                                    @if($camion->franchise)
                                        {{ $camion->franchise->nom_entreprise }}
                                    @else
                                        Non attribué
                                    @endif
                                </div>
                                @if($camion->date_prochaine_revision)
                                <div class="text-warning small">
                                    Révision: {{ $camion->date_prochaine_revision->format('d/m/Y') }}
                                </div>
                                @endif
                            </div>
                            <span class="badge bg-{{ $camion->statut === 'maintenance' ? 'danger' : 'warning' }}">
                                {{ ucfirst($camion->statut) }}
                            </span>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-check-circle fa-2x mb-3"></i>
                            <p>Aucune maintenance prévue</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Commandes récentes -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Commandes récentes</h6>
            <a href="{{ route('admin.commandes.index') }}" class="btn btn-sm btn-primary">Voir toutes</a>
        </div>
        <div class="card-body">
            @if($commandes_recentes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>N° Commande</th>
                                <th>Franchise</th>
                                <th>Entrepôt</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($commandes_recentes as $commande)
                            <tr>
                                <td><strong>{{ $commande->numero_commande }}</strong></td>
                                <td>{{ $commande->franchise->nom_entreprise }}</td>
                                <td>{{ $commande->entrepot->nom }}</td>
                                <td>{{ number_format($commande->montant_total, 2) }}€</td>
                                <td>
                                    <span class="badge bg-{{ $commande->statut === 'livree' ? 'success' : ($commande->statut === 'en_attente' ? 'warning' : 'info') }}">
                                        {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                                    </span>
                                </td>
                                <td>{{ $commande->date_commande->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.commandes.show', $commande) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                    <p>Aucune commande récente</p>
                </div>
            @endif
        </div>
    </div>
@endsection
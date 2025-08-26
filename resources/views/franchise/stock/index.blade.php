@extends('layouts.franchise')

@section('title', 'Gestion du Stock')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion du Stock</h1>
        <!-- <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.stock.rapport') }}" class="btn btn-outline-primary me-2">
                <i class="fas fa-chart-bar me-2"></i>Rapport
            </a>
        </div> -->
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Produits
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total_produits'] }}</div>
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
                                Stock Bas
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['stock_bas'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Rupture Stock
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['rupture_stock'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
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
                                Valeur Totale
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['valeur_totale'], 2) }}€</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Filtrer les produits</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Rechercher</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nom ou code produit...">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Catégorie</label>
                    <select name="category" class="form-control">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie }}" {{ request('category') == $categorie ? 'selected' : '' }}>
                                {{ $categorie }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-control">
                        <option value="">Tous</option>
                        <option value="stock_bas" {{ request('statut') == 'stock_bas' ? 'selected' : '' }}>Stock bas</option>
                        <option value="rupture" {{ request('statut') == 'rupture' ? 'selected' : '' }}>Rupture</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('franchise.stock.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste du stock -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Inventaire</h6>
        </div>
        <div class="card-body">
            @if($stocks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Code</th>
                                <th>Catégorie</th>
                                <th>Stock Actuel</th>
                                <th>Livré</th>
                                <th>Vendu</th>
                                <th>Seuil Alerte</th>
                                <th>Valeur</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stocks as $stock)
                                <tr class="{{ $stock->quantite_disponible <= 0 ? 'table-danger' : ($stock->quantite_disponible <= $stock->seuil_alerte ? 'table-warning' : '') }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($stock->produit->image)
                                                <img src="{{ asset('storage/' . $stock->produit->image) }}" class="rounded me-2" width="40" height="40">
                                            @endif
                                            <div>
                                                <strong>{{ $stock->produit->nom }}</strong>
                                                @if($stock->produit->description)
                                                    <small class="text-muted d-block">{{ Str::limit($stock->produit->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $stock->produit->reference }}</span>
                                    </td>
                                    <td>{{ $stock->produit->categorie ?? 'Non définie' }}</td>
                                    <td>
                                        <span class="fw-bold {{ $stock->quantite_disponible <= 0 ? 'text-danger' : ($stock->quantite_disponible <= $stock->seuil_alerte ? 'text-warning' : 'text-success') }}">
                                            {{ $stock->quantite_disponible }}
                                        </span>
                                        {{ $stock->produit->unite_mesure ?? 'unité' }}
                                        @if($stock->quantite_disponible <= 0)
                                            <span class="badge bg-danger ms-1">Rupture</span>
                                        @elseif($stock->quantite_disponible <= $stock->seuil_alerte)
                                            <span class="badge bg-warning ms-1">Stock bas</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-success">
                                            {{ $stock->quantite_livree }} {{ $stock->produit->unite_mesure ?? 'unité' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-primary">
                                            {{ $stock->quantite_vendue }} {{ $stock->produit->unite_mesure ?? 'unité' }}
                                        </span>
                                    </td>
                                    <td>{{ $stock->seuil_alerte }} {{ $stock->produit->unite_mesure ?? 'unité' }}</td>
                                    <td>{{ number_format($stock->quantite_disponible * ($stock->produit->prix_unitaire ?? 0), 2) }}€</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('franchise.stock.show', $stock->id) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('franchise.commandes.create') }}" class="btn btn-sm btn-outline-success" title="Commander plus">
                                                <i class="fas fa-shopping-cart"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{ $stocks->links() }}
            @else
                <div class="text-center py-4">
                    <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucun produit en stock</p>
                </div>
            @endif
        </div>
    </div>

@endsection

@section('scripts')
<script>
// Scripts pour la page stock
console.log('Page stock chargée');
</script>
@endsection
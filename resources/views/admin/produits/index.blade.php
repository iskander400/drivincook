@extends('layouts.admin')

@section('title', 'Gestion des produits')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion des produits</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.produits.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter un produit
            </a>
        </div>
    </div>

    <!-- Statistiques produits -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total produits
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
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
                                Produits actifs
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
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Stock faible
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['stock_faible'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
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
                                Catégories
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['categories'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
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
                    <label class="form-label">Catégorie</label>
                    <select name="categorie" class="form-control">
                        <option value="">Toutes</option>
                        <option value="entree" {{ request('categorie') == 'entree' ? 'selected' : '' }}>Entrées</option>
                        <option value="plat" {{ request('categorie') == 'plat' ? 'selected' : '' }}>Plats</option>
                        <option value="dessert" {{ request('categorie') == 'dessert' ? 'selected' : '' }}>Desserts</option>
                        <option value="boisson" {{ request('categorie') == 'boisson' ? 'selected' : '' }}>Boissons</option>
                        <option value="ingredient" {{ request('categorie') == 'ingredient' ? 'selected' : '' }}>Ingrédients</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control">
                        <option value="">Tous</option>
                        <option value="fini" {{ request('type') == 'fini' ? 'selected' : '' }}>Produit fini</option>
                        <option value="ingredient" {{ request('type') == 'ingredient' ? 'selected' : '' }}>Ingrédient</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Recherche</label>
                    <input type="text" name="search" class="form-control" placeholder="Nom, référence..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des produits -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Catalogue des produits</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Référence</th>
                            <th>Catégorie</th>
                            <th>Prix unitaire</th>
                            <th>Stock total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produits ?? [] as $produit)
                            <tr>
                                <td>
                                    @if($produit->image)
                                        <img src="{{ asset('storage/'.$produit->image) }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; object-fit: cover;" style="width: 50px; height: 50px; border-radius: 5px;">
                                            <i class="fas fa-box text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="font-weight-bold">{{ $produit->nom }}</td>
                                <td><code>{{ $produit->reference }}</code></td>
                                <td>
                                    @php
                                        $categoryColors = [
                                            'entree' => 'info',
                                            'plat' => 'primary',
                                            'dessert' => 'warning',
                                            'boisson' => 'secondary',
                                            'ingredient' => 'dark'
                                        ];
                                        $color = $categoryColors[$produit->categorie] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($produit->categorie) }}</span>
                                </td>
                                <td>{{ number_format($produit->prix_unitaire, 2) }}€</td>
                                <td>
                                    @php
                                        $stockTotal = $produit->stocks ? $produit->stocks->sum('quantite_disponible') : 0;
                                        $stockColor = $stockTotal == 0 ? 'secondary' : ($stockTotal <= 10 ? 'danger' : ($stockTotal <= 50 ? 'warning' : 'success'));
                                        $stockText = $stockTotal == 0 ? 'Non configuré' : $stockTotal . ' ' . $produit->unite_mesure;
                                    @endphp
                                    <span class="badge bg-{{ $stockColor }}">{{ $stockText }}</span>
                                </td>
                                <td>
                                    @if($produit->actif)
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-danger">Inactif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.produits.show', $produit) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.produits.edit', $produit) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-info" disabled>
                                            <i class="fas fa-warehouse"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun produit trouvé</p>
                                    <a href="{{ route('admin.produits.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Ajouter le premier produit
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Alerte stocks bas -->
    @if(isset($alertes_stock) && $alertes_stock->count() > 0)
        <div class="card border-left-warning shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>Alertes de stock
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Entrepôt</th>
                                <th>Stock actuel</th>
                                <th>Seuil d'alerte</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alertes_stock as $alerte)
                                <tr>
                                    <td>{{ $alerte->produit->nom }}</td>
                                    <td>{{ $alerte->entrepot->nom }}</td>
                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $alerte->quantite_disponible }} {{ $alerte->produit->unite_mesure }}
                                        </span>
                                    </td>
                                    <td>{{ $alerte->seuil_alerte }} {{ $alerte->produit->unite_mesure }}</td>
                                    <td>
                                        <a href="{{ route('admin.stocks.approvisioner', $alerte) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-plus me-1"></i>Approvisionner
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
@extends('layouts.admin')

@section('title', 'Gestion des stocks - ' . $entrepot->nom)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <div>
            <h1 class="h2">Stocks - {{ $entrepot->nom }}</h1>
            <p class="text-muted">{{ $entrepot->adresse }}, {{ $entrepot->ville }}</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#addStockModal">
                <i class="fas fa-plus me-2"></i>Ajouter un produit en stock
            </button>
            <a href="{{ route('admin.entrepots.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour aux entrepôts
            </a>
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

    <!-- Statistiques du stock -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Produits en stock
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stocks->count() }}</div>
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
                                Quantité totale
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stocks->sum('quantite_disponible') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cubes fa-2x text-gray-300"></i>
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
                                Alertes
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ $stocks->filter(function($stock) { return $stock->quantite_disponible <= $stock->seuil_alerte; })->count() }}
                            </div>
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
                                Produits disponibles
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $produits->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-plus-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table des stocks -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Stocks actuels</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Référence</th>
                            <th>Catégorie</th>
                            <th>Stock disponible</th>
                            <th>Seuil d'alerte</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stocks as $stock)
                            <tr>
                                <td class="font-weight-bold">{{ $stock->produit->nom }}</td>
                                <td><code>{{ $stock->produit->reference }}</code></td>
                                <td>
                                    @php
                                        $categoryColors = [
                                            'entree' => 'info',
                                            'plat' => 'primary',
                                            'dessert' => 'warning',
                                            'boisson' => 'secondary',
                                            'ingredient' => 'dark'
                                        ];
                                        $color = $categoryColors[$stock->produit->categorie] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($stock->produit->categorie) }}</span>
                                </td>
                                <td>
                                    @php 
                                        $stockColor = $stock->quantite_disponible <= $stock->seuil_alerte ? 'danger' : 
                                                     ($stock->quantite_disponible <= $stock->seuil_alerte * 2 ? 'warning' : 'success');
                                    @endphp
                                    <span class="badge bg-{{ $stockColor }}">
                                        {{ $stock->quantite_disponible }} {{ $stock->produit->unite_mesure }}
                                    </span>
                                </td>
                                <td>{{ $stock->seuil_alerte }} {{ $stock->produit->unite_mesure }}</td>
                                <td>
                                    @if($stock->quantite_disponible == 0)
                                        <span class="badge bg-danger">Rupture</span>
                                    @elseif($stock->quantite_disponible <= $stock->seuil_alerte)
                                        <span class="badge bg-warning">Alerte</span>
                                    @else
                                        <span class="badge bg-success">OK</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#editStockModal{{ $stock->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-success" 
                                                data-bs-toggle="modal" data-bs-target="#restockModal{{ $stock->id }}">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal d'édition du stock -->
                            <div class="modal fade" id="editStockModal{{ $stock->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.entrepots.stocks.update', [$entrepot, $stock]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Modifier le stock - {{ $stock->produit->nom }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="quantite_disponible{{ $stock->id }}" class="form-label">Quantité disponible</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="quantite_disponible{{ $stock->id }}" 
                                                               name="quantite_disponible" value="{{ $stock->quantite_disponible }}" min="0" required>
                                                        <span class="input-group-text">{{ $stock->produit->unite_mesure }}</span>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="seuil_alerte{{ $stock->id }}" class="form-label">Seuil d'alerte</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="seuil_alerte{{ $stock->id }}" 
                                                               name="seuil_alerte" value="{{ $stock->seuil_alerte }}" min="0" required>
                                                        <span class="input-group-text">{{ $stock->produit->unite_mesure }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal de réapprovisionnement -->
                            <div class="modal fade" id="restockModal{{ $stock->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.entrepots.stocks.update', [$entrepot, $stock]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Réapprovisionner - {{ $stock->produit->nom }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-info">
                                                    <strong>Stock actuel :</strong> {{ $stock->quantite_disponible }} {{ $stock->produit->unite_mesure }}
                                                </div>
                                                <div class="mb-3">
                                                    <label for="quantite_ajout{{ $stock->id }}" class="form-label">Quantité à ajouter</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="quantite_ajout{{ $stock->id }}" 
                                                               name="quantite_ajout" min="1" required>
                                                        <span class="input-group-text">{{ $stock->produit->unite_mesure }}</span>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="quantite_disponible" value="{{ $stock->quantite_disponible }}">
                                                <input type="hidden" name="seuil_alerte" value="{{ $stock->seuil_alerte }}">
                                                <input type="hidden" name="action" value="restock">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-success">Réapprovisionner</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun stock configuré dans cet entrepôt</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStockModal">
                                        <i class="fas fa-plus me-2"></i>Ajouter le premier produit
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal d'ajout de stock -->
    <div class="modal fade" id="addStockModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.entrepots.stocks.add', $entrepot) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter un produit en stock</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="produit_id" class="form-label">Produit *</label>
                            <select class="form-control" id="produit_id" name="produit_id" required>
                                <option value="">Sélectionner un produit</option>
                                @foreach($produits as $produit)
                                    <option value="{{ $produit->id }}">{{ $produit->nom }} ({{ $produit->reference }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="quantite_disponible" class="form-label">Quantité initiale *</label>
                            <input type="number" class="form-control" id="quantite_disponible" name="quantite_disponible" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="seuil_alerte" class="form-label">Seuil d'alerte *</label>
                            <input type="number" class="form-control" id="seuil_alerte" name="seuil_alerte" min="0" required>
                            <div class="form-text">Seuil en dessous duquel une alerte sera générée</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Ajouter le stock</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
// Gestion de la logique de réapprovisionnement
document.addEventListener('DOMContentLoaded', function() {
    // Pour tous les formulaires de réapprovisionnement
    document.querySelectorAll('form[action*="stocks"][action*="update"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const actionInput = this.querySelector('input[name="action"]');
            if (actionInput && actionInput.value === 'restock') {
                const quantiteActuelle = parseInt(this.querySelector('input[name="quantite_disponible"]').value);
                const quantiteAjout = parseInt(this.querySelector('input[name="quantite_ajout"]').value);
                const nouvelleQuantite = quantiteActuelle + quantiteAjout;
                
                // Mettre à jour le champ quantite_disponible avec la nouvelle valeur
                this.querySelector('input[name="quantite_disponible"]').value = nouvelleQuantite;
            }
        });
    });
});
</script>
@endsection
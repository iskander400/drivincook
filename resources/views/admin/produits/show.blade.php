@extends('layouts.admin')

@section('title', 'Détails du produit')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">{{ $produit->nom }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.produits.edit', $produit) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Modifier
                </a>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="fas fa-trash me-2"></i>Supprimer
                </button>
            </div>
            <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informations générales -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations générales</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Nom du produit</h6>
                            <p class="h5">{{ $produit->nom }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Référence</h6>
                            <p><code class="h6">{{ $produit->reference }}</code></p>
                        </div>
                    </div>

                    @if($produit->description)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="text-muted">Description</h6>
                            <p>{{ $produit->description }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <h6 class="text-muted">Catégorie</h6>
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
                            <span class="badge bg-{{ $color }} fs-6">{{ ucfirst($produit->categorie) }}</span>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Prix unitaire</h6>
                            <p class="h5 text-success">{{ number_format($produit->prix_unitaire, 2) }}€</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Unité de mesure</h6>
                            <p>{{ $produit->unite_mesure }}</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Statut</h6>
                            @if($produit->actif)
                                <span class="badge bg-success fs-6">Actif</span>
                            @else
                                <span class="badge bg-danger fs-6">Inactif</span>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Créé le</h6>
                            <p>{{ $produit->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock par entrepôt -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Stock par entrepôt</h6>
                    <button class="btn btn-sm btn-primary" disabled>
                        <i class="fas fa-plus me-1"></i>Ajouter stock
                    </button>
                </div>
                <div class="card-body">
                    @if($produit->stocks && $produit->stocks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Entrepôt</th>
                                        <th>Stock disponible</th>
                                        <th>Seuil d'alerte</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($produit->stocks as $stock)
                                        <tr>
                                            <td>{{ $stock->entrepot->nom ?? 'Entrepôt non défini' }}</td>
                                            <td>
                                                @php $color = $stock->quantite_disponible <= $stock->seuil_alerte ? 'danger' : 'success'; @endphp
                                                <span class="badge bg-{{ $color }}">
                                                    {{ $stock->quantite_disponible }} {{ $produit->unite_mesure }}
                                                </span>
                                            </td>
                                            <td>{{ $stock->seuil_alerte }} {{ $produit->unite_mesure }}</td>
                                            <td>
                                                @if($stock->quantite_disponible <= $stock->seuil_alerte)
                                                    <span class="badge bg-warning">Alerte</span>
                                                @elseif($stock->quantite_disponible == 0)
                                                    <span class="badge bg-danger">Rupture</span>
                                                @else
                                                    <span class="badge bg-success">OK</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" disabled>
                                                    <i class="fas fa-plus"></i> Approvisionner
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-warehouse fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun stock configuré pour ce produit</p>
                            <button class="btn btn-primary" disabled>
                                <i class="fas fa-plus me-2"></i>Configurer le stock
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Image du produit -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Image du produit</h6>
                </div>
                <div class="card-body text-center">
                    @if($produit->image)
                        <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" 
                             class="img-fluid rounded mb-3" style="max-height: 250px;">
                        <p class="small text-muted">{{ basename($produit->image) }}</p>
                    @else
                        <div class="text-muted py-4">
                            <i class="fas fa-image fa-4x mb-3"></i>
                            <p>Aucune image</p>
                            <a href="{{ route('admin.produits.edit', $produit) }}" class="btn btn-outline-primary">
                                <i class="fas fa-plus me-2"></i>Ajouter une image
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="h4 mb-0 font-weight-bold text-primary">
                                {{ $produit->stocks ? $produit->stocks->sum('quantite_disponible') : 0 }}
                            </div>
                            <div class="small text-muted">Stock total</div>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-0 font-weight-bold text-info">0</div>
                            <div class="small text-muted">Commandes</div>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="h4 mb-0 font-weight-bold text-success">0</div>
                            <div class="small text-muted">Ventes (mois)</div>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-0 font-weight-bold text-warning">
                                {{ $produit->stocks ? $produit->stocks->where('quantite_disponible', '<=', DB::raw('seuil_alerte'))->count() : 0 }}
                            </div>
                            <div class="small text-muted">Alertes stock</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de suppression -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Supprimer le produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le produit <strong>{{ $produit->nom }}</strong> ?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Cette action supprimera également :
                        <ul class="mb-0 mt-2">
                            <li>Tous les stocks associés</li>
                            <li>L'historique des commandes</li>
                            <li>L'image du produit</li>
                        </ul>
                    </div>
                    <p class="text-danger"><small>Cette action est irréversible.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form action="{{ route('admin.produits.destroy', $produit) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
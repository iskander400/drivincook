@extends('layouts.admin')

@section('title', 'Gestion des commandes')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion des commandes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button class="btn btn-primary" disabled>
                <i class="fas fa-plus me-2"></i>Nouvelle commande
            </button>
        </div>
    </div>

    <!-- Statistiques des commandes -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Commandes du jour
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['commandes_jour'] }}</div>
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
                                Commandes livrées
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['commandes_livrees'] }}</div>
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
                                En préparation
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['commandes_preparation'] }}</div>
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
                                Chiffre d'affaires
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['ca_total'], 2) }}€</div>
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
            <h6 class="m-0 font-weight-bold text-primary">Filtrer les commandes</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="validee" {{ request('statut') === 'validee' ? 'selected' : '' }}>Validée</option>
                        <option value="preparee" {{ request('statut') === 'preparee' ? 'selected' : '' }}>Préparée</option>
                        <option value="livree" {{ request('statut') === 'livree' ? 'selected' : '' }}>Livrée</option>
                        <option value="annulee" {{ request('statut') === 'annulee' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Franchise</label>
                    <select name="franchise" class="form-control">
                        <option value="">Toutes les franchises</option>
                        @foreach($franchises as $franchise)
                            <option value="{{ $franchise->id }}" {{ request('franchise') == $franchise->id ? 'selected' : '' }}>
                                {{ $franchise->nom_entreprise }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('admin.commandes.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des commandes -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Commandes récentes</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Date/Heure</th>
                            <th>Franchise</th>
                            <th>Livraison</th>
                            <th>Quantité</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($commandes as $commande)
                            <tr>
                                <td>{{ $commande->numero_commande }}</td>
                                <td>{{ $commande->date_commande->format('d/m/Y H:i') }}</td>
                                <td>{{ $commande->franchise->nom_entreprise ?? 'N/A' }}</td>
                                <td>
                                    @if($commande->mode_livraison === 'livraison_camion')
                                        <span class="badge bg-primary">
                                            <i class="fas fa-truck me-1"></i>Camion
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="fas fa-warehouse me-1"></i>Entrepôt
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $quantiteTotale = $commande->details->sum('quantite');
                                        $nombreProduits = $commande->details->count();
                                    @endphp
                                    <span class="badge bg-info">{{ $quantiteTotale }} articles</span>
                                    <small class="text-muted d-block">{{ $nombreProduits }} produits</small>
                                </td>
                                <td>{{ number_format($commande->montant_total, 2) }}€</td>
                                <td>
                                    <span class="badge bg-{{ $commande->statut === 'livree' ? 'success' : ($commande->statut === 'en_attente' ? 'warning' : 'info') }}">
                                        {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.commandes.show', $commande) }}" class="btn btn-sm btn-primary" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.commandes.updateStatut', $commande) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="statut" class="form-select form-select-sm d-inline w-auto" onchange="confirmStatusChange(this, '{{ $commande->statut }}')" title="Changer statut">
                                            <option value="en_attente" {{ $commande->statut === 'en_attente' ? 'selected' : '' }}>En attente</option>
                                            <option value="validee" {{ $commande->statut === 'validee' ? 'selected' : '' }}>Validée</option>
                                            <option value="preparee" {{ $commande->statut === 'preparee' ? 'selected' : '' }}>Préparée</option>
                                            <option value="livree" {{ $commande->statut === 'livree' ? 'selected' : '' }}>Livrée</option>
                                            <option value="annulee" {{ $commande->statut === 'annulee' ? 'selected' : '' }}>Annulée</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucune commande trouvée</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($commandes->hasPages())
                <div class="card-footer">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <p class="text-muted mb-0">
                                Affichage de {{ $commandes->firstItem() }} à {{ $commandes->lastItem() }} 
                                sur {{ $commandes->total() }} commandes
                            </p>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                @if($commandes->previousPageUrl())
                                    <a href="{{ $commandes->appends(request()->query())->previousPageUrl() }}" 
                                       class="btn btn-outline-primary btn-sm me-2">
                                        <i class="fas fa-chevron-left me-1"></i>Précédent
                                    </a>
                                @endif
                                
                                <span class="btn btn-sm btn-outline-secondary me-2">
                                    Page {{ $commandes->currentPage() }} sur {{ $commandes->lastPage() }}
                                </span>
                                
                                @if($commandes->nextPageUrl())
                                    <a href="{{ $commandes->appends(request()->query())->nextPageUrl() }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        Suivant<i class="fas fa-chevron-right ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pagination complète -->
                    <div class="mt-3">
                        {{ $commandes->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Section de développement futur -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">À venir : Tableau de bord commandes</h6>
                </div>
                <div class="card-body">
                    <h6>Fonctionnalités prévues :</h6>
                    <ul class="small">
                        <li>📊 Dashboard temps réel des commandes</li>
                        <li>🔔 Notifications de nouvelles commandes</li>
                        <li>⏱️ Temps de préparation moyen</li>
                        <li>📈 Analyse des ventes par période</li>
                        <li>🚚 Suivi des livraisons</li>
                        <li>💰 Calcul automatique des commissions</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Intégration avec le système</h6>
                </div>
                <div class="card-body">
                    <h6>Liens avec les autres modules :</h6>
                    <ul class="small">
                        <li>🏪 <strong>Franchises :</strong> Attribution automatique des commandes</li>
                        <li>📦 <strong>Stocks :</strong> Déduction automatique des quantités</li>
                        <li>🚛 <strong>Camions :</strong> Planification des livraisons</li>
                        <li>👥 <strong>Clients :</strong> Historique des commandes</li>
                        <li>💳 <strong>Paiements :</strong> Gestion des transactions</li>
                        <li>📱 <strong>App mobile :</strong> Interface de commande</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function confirmStatusChange(selectElement, currentStatus) {
    const newStatus = selectElement.value;
    const form = selectElement.closest('form');
    
    // Si on passe de "en_attente" à "validee"
    if (currentStatus === 'en_attente' && newStatus === 'validee') {
        if (confirm('⚠️ Attention !\n\nValider cette commande va automatiquement déduire les quantités du stock.\n\nÊtes-vous sûr de vouloir valider cette commande ?')) {
            form.submit();
        } else {
            selectElement.value = currentStatus; // Remettre l'ancien statut
        }
    }
    // Si on annule une commande validée
    else if (currentStatus === 'validee' && newStatus === 'annulee') {
        if (confirm('Annuler cette commande va restaurer les quantités en stock.\n\nConfirmez-vous l\'annulation ?')) {
            form.submit();
        } else {
            selectElement.value = currentStatus;
        }
    }
    // Pour tous les autres changements de statut
    else {
        form.submit();
    }
}
</script>
@endsection
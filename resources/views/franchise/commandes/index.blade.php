@extends('layouts.franchise')

@section('title', 'Mes Commandes')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mes Commandes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.commandes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvelle commande
            </a>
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
                                Total commandes
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total_commandes'] }}</div>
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
                                Ce mois
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['commandes_mois'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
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
                                En attente
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['en_attente'] }}</div>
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
                                Montant ce mois
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['montant_mois'], 2) }}€</div>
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
                        <option value="en_preparation" {{ request('statut') === 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                        <option value="prete" {{ request('statut') === 'prete' ? 'selected' : '' }}>Prête</option>
                        <option value="livree" {{ request('statut') === 'livree' ? 'selected' : '' }}>Livrée</option>
                        <option value="annulee" {{ request('statut') === 'annulee' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date début</label>
                    <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date fin</label>
                    <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('franchise.commandes.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des commandes -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Historique des commandes</h6>
        </div>
        <div class="card-body">
            @if($commandes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>N° Commande</th>
                                <th>Date</th>
                                <th>Livraison prévue</th>
                                <th>Mode livraison</th>
                                <th>Montant total</th>
                                <th>DrivnCook</th>
                                <th>Libre</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($commandes as $commande)
                                <tr>
                                    <td>
                                        <a href="{{ route('franchise.commandes.show', $commande) }}" class="text-decoration-none">
                                            {{ $commande->numero_commande }}
                                        </a>
                                    </td>
                                    <td>{{ $commande->date_commande->format('d/m/Y') }}</td>
                                    <td>{{ $commande->date_livraison_prevue ? $commande->date_livraison_prevue->format('d/m/Y') : '-' }}</td>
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
                                    <td class="font-weight-bold">{{ number_format($commande->montant_total, 2) }}€</td>
                                    <td class="text-success">{{ number_format($commande->montant_drivncook, 2) }}€</td>
                                    <td class="text-warning">{{ number_format($commande->montant_libre, 2) }}€</td>
                                    <td>
                                        @switch($commande->statut)
                                            @case('en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('validee')
                                                <span class="badge bg-info">Validée</span>
                                                @break
                                            @case('preparee')
                                                <span class="badge bg-primary">Préparée</span>
                                                @break
                                            @case('en_preparation')
                                                <span class="badge bg-info">En préparation</span>
                                                @break
                                            @case('prete')
                                                <span class="badge bg-primary">Prête</span>
                                                @break
                                            @case('livree')
                                                <span class="badge bg-success">Livrée</span>
                                                @break
                                            @case('annulee')
                                                <span class="badge bg-danger">Annulée</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('franchise.commandes.show', $commande) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($commande->statut === 'en_attente')
                                                <a href="{{ route('franchise.commandes.edit', $commande) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('franchise.commandes.destroy', $commande) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette commande ?')" 
                                                            title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{ $commandes->links() }}
            @else
                <div class="text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucune commande trouvée</p>
                    <a href="{{ route('franchise.commandes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Créer ma première commande
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
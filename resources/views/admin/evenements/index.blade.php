@extends('layouts.admin')

@section('title', 'Gestion des Événements')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>
            <!-- <i class="fas fa-calendar-alt text-primary me-2"></i> -->
            Gestion des Événements</h1>
            <p class="text-muted mb-0">Organisez dégustations, promotions et animations pour vos clients</p>
        </div>
        <a href="{{ route('admin.evenements.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Créer un événement
        </a>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistiques['total_evenements'] }}</h4>
                            <p class="mb-0">Total événements</p>
                        </div>
                        <i class="fas fa-calendar-check fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistiques['evenements_planifies'] }}</h4>
                            <p class="mb-0">Planifiés</p>
                        </div>
                        <i class="fas fa-clock fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistiques['evenements_en_cours'] }}</h4>
                            <p class="mb-0">En cours</p>
                        </div>
                        <i class="fas fa-play fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistiques['total_inscriptions'] }}</h4>
                            <p class="mb-0">Total inscriptions</p>
                        </div>
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Recherche</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Titre, description, lieu...">
                </div>
                <div class="col-md-3">
                    <label for="type" class="form-label">Type d'événement</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">Tous les types</option>
                        <option value="degustation" {{ request('type') == 'degustation' ? 'selected' : '' }}>
                            Dégustation
                        </option>
                        <option value="achat_avantageux" {{ request('type') == 'achat_avantageux' ? 'selected' : '' }}>
                            Achat avantageux
                        </option>
                        <option value="animation" {{ request('type') == 'animation' ? 'selected' : '' }}>
                            Animation
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="planifie" {{ request('statut') == 'planifie' ? 'selected' : '' }}>
                             Planifié
                        </option>
                        <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>
                             En cours
                        </option>
                        <option value="termine" {{ request('statut') == 'termine' ? 'selected' : '' }}>
                             Terminé
                        </option>
                        <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>
                             Annulé
                        </option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                    <a href="{{ route('admin.evenements.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des événements -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Liste des événements ({{ $evenements->total() }})</h5>
        </div>
        <div class="card-body">
            @if($evenements->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Événement</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Lieu</th>
                                <th>Statut</th>
                                <th>Inscriptions</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($evenements as $evenement)
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1">{{ $evenement->titre }}</h6>
                                            <small class="text-muted">{{ Str::limit($evenement->description, 60) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ $evenement->type_evenement_libelle }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $evenement->date_debut->format('d/m/Y') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $evenement->date_debut->format('H:i') }}</small>
                                            @if($evenement->date_fin)
                                                <br><small>→ {{ $evenement->date_fin->format('d/m H:i') }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($evenement->lieu)
                                            <small>{{ $evenement->lieu }}</small>
                                        @elseif($evenement->camion)
                                            <small><i class="fas fa-truck"></i> {{ $evenement->camion->nom }}</small>
                                        @elseif($evenement->entrepot)
                                            <small><i class="fas fa-warehouse"></i> {{ $evenement->entrepot->nom }}</small>
                                        @else
                                            <small class="text-muted">À définir</small>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($evenement->statut)
                                            @case('planifie')
                                                <span class="badge bg-info">{{ $evenement->statut_libelle }}</span>
                                                @break
                                            @case('en_cours')
                                                <span class="badge bg-success">{{ $evenement->statut_libelle }}</span>
                                                @break
                                            @case('termine')
                                                <span class="badge bg-secondary">{{ $evenement->statut_libelle }}</span>
                                                @break
                                            @case('annule')
                                                <span class="badge bg-danger">{{ $evenement->statut_libelle }}</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td class="text-center">
                                        @if($evenement->inscription_requise)
                                            <div>
                                                <strong>{{ $evenement->inscriptions_count }}</strong>
                                                @if($evenement->places_disponibles)
                                                    / {{ $evenement->places_disponibles }}
                                                @endif
                                            </div>
                                            @if($evenement->places_restantes !== null)
                                                <small class="text-muted">{{ $evenement->places_restantes }} restantes</small>
                                            @endif
                                        @else
                                            <small class="text-muted">Pas d'inscription</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.evenements.show', $evenement) }}" 
                                               class="btn btn-outline-info" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($evenement->peutEtreModifie())
                                                <a href="{{ route('admin.evenements.edit', $evenement) }}" 
                                                   class="btn btn-outline-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                            @if($evenement->peutEtreModifie())
                                                <form method="POST" action="{{ route('admin.evenements.destroy', $evenement) }}" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Supprimer">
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

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $evenements->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun événement trouvé</h5>
                    <p class="text-muted">Commencez by créer votre premier événement !</p>
                    <a href="{{ route('admin.evenements.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Créer un événement
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
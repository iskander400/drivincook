@extends('layouts.franchise')

@section('title', 'Gestion des Plats')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <div>
            <h1 class="h2">Plats du menu : {{ $menu->getNom() }}</h1>
            <p class="text-muted mb-0">{{ $menu->getDescription() ?: 'Aucune description' }}</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.menus.show', $menu) }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Retour au menu
            </a>
            <a href="{{ route('franchise.menus.plats.create', $menu) }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouveau plat
            </a>
        </div>
    </div>

    <!-- Statistiques des plats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total plats
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $plats->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-utensils fa-2x text-gray-300"></i>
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
                                Disponibles
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $plats->where('disponible', true)->count() }}</div>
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
                                Populaires
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $plats->where('populaire', true)->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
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
                                Prix moyen
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                @if($plats->count() > 0)
                                    {{ number_format($plats->avg('prix'), 2) }}€
                                @else
                                    0€
                                @endif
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

    <!-- Actions rapides -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Actions rapides</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('franchise.menus.plats.index', $menu) }}" method="GET" class="d-inline">
                        <div class="input-group">
                            <select name="filter" class="form-select">
                                <option value="">Tous les plats</option>
                                <option value="disponible" {{ request('filter') === 'disponible' ? 'selected' : '' }}>Disponibles uniquement</option>
                                <option value="indisponible" {{ request('filter') === 'indisponible' ? 'selected' : '' }}>Indisponibles uniquement</option>
                                <option value="populaire" {{ request('filter') === 'populaire' ? 'selected' : '' }}>Populaires uniquement</option>
                                <option value="vegetarien" {{ request('filter') === 'vegetarien' ? 'selected' : '' }}>Végétariens uniquement</option>
                                <option value="vegan" {{ request('filter') === 'vegan' ? 'selected' : '' }}>Vegan uniquement</option>
                                <option value="sans_gluten" {{ request('filter') === 'sans_gluten' ? 'selected' : '' }}>Sans gluten uniquement</option>
                            </select>
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-filter me-1"></i>Filtrer
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    @if(request('filter'))
                        <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Réinitialiser le filtre
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des plats -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des plats</h6>
        </div>
        <div class="card-body">
            @if($plats->count() > 0)
                <div class="row">
                    @foreach($plats as $plat)
                        <div class="col-lg-6 col-xl-4 mb-4">
                            <div class="card h-100 {{ $plat->disponible ? '' : 'opacity-75' }}">
                                @if($plat->image_url)
                                    <img src="{{ $plat->image_url }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $plat->getNom() }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-utensils fa-3x text-muted"></i>
                                    </div>
                                @endif
                                
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title mb-0">{{ $plat->getNom() }}</h6>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('franchise.menus.plats.show', [$menu, $plat]) }}">
                                                        <i class="fas fa-eye me-2"></i>Voir détails
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('franchise.menus.plats.edit', [$menu, $plat]) }}">
                                                        <i class="fas fa-edit me-2"></i>Modifier
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('franchise.menus.plats.toggle-disponibilite', [$menu, $plat]) }}" method="POST" class="dropdown-item p-0">
                                                        @csrf
                                                        <button type="submit" class="btn btn-link dropdown-item">
                                                            @if($plat->disponible)
                                                                <i class="fas fa-eye-slash me-2"></i>Rendre indisponible
                                                            @else
                                                                <i class="fas fa-eye me-2"></i>Rendre disponible
                                                            @endif
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('franchise.menus.plats.toggle-populaire', [$menu, $plat]) }}" method="POST" class="dropdown-item p-0">
                                                        @csrf
                                                        <button type="submit" class="btn btn-link dropdown-item">
                                                            @if($plat->populaire)
                                                                <i class="fas fa-star-half-alt me-2"></i>Retirer de populaires
                                                            @else
                                                                <i class="fas fa-star me-2"></i>Marquer populaire
                                                            @endif
                                                        </button>
                                                    </form>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('franchise.menus.plats.destroy', [$menu, $plat]) }}" method="POST" class="dropdown-item p-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-link dropdown-item text-danger" 
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce plat ?')">
                                                            <i class="fas fa-trash me-2"></i>Supprimer
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    @if($plat->getDescription())
                                        <p class="card-text text-muted small mb-2">{{ Str::limit($plat->getDescription(), 80) }}</p>
                                    @endif
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="h6 text-primary mb-0">{{ $plat->prix_format }}</span>
                                            @if($plat->temps_preparation)
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>{{ $plat->temps_preparation_format }}
                                                </small>
                                            @endif
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge {{ $plat->disponible ? 'bg-success' : 'bg-secondary' }}">
                                                <i class="fas fa-{{ $plat->disponible ? 'check' : 'times' }} me-1"></i>
                                                {{ $plat->disponible ? 'Disponible' : 'Indisponible' }}
                                            </span>
                                            <small class="text-muted">Ordre: {{ $plat->ordre }}</small>
                                        </div>
                                        
                                        <div class="d-flex flex-wrap gap-1">
                                            @if($plat->populaire)
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-star me-1"></i>Populaire
                                                </span>
                                            @endif
                                            @if($plat->vegetarien)
                                                <span class="badge bg-success">Végétarien</span>
                                            @endif
                                            @if($plat->vegan)
                                                <span class="badge bg-success">Vegan</span>
                                            @endif
                                            @if($plat->sans_gluten)
                                                <span class="badge bg-info">Sans gluten</span>
                                            @endif
                                            @if($plat->calories)
                                                <span class="badge bg-secondary">{{ $plat->calories }} cal</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                    <p class="text-muted">
                        @if(request('filter'))
                            Aucun plat trouvé avec ce filtre
                        @else
                            Aucun plat dans ce menu
                        @endif
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        @if(request('filter'))
                            <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Réinitialiser le filtre
                            </a>
                        @endif
                        <a href="{{ route('franchise.menus.plats.create', $menu) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Ajouter un plat
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
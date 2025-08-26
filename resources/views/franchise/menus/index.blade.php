@extends('layouts.franchise')

@section('title', 'Gestion des Menus')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion des Menus</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.menus.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouveau menu
            </a>
        </div>
    </div>

    <!-- Statistiques des menus -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total menus
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $menus->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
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
                                Menus actifs
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $menus->where('actif', true)->count() }}</div>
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
                                Total plats
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $menus->sum(function($menu) { return $menu->plats->count(); }) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-utensils fa-2x text-gray-300"></i>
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
                                Plats disponibles
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $menus->sum(function($menu) { return $menu->plats->where('disponible', true)->count(); }) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des menus -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Mes menus</h6>
        </div>
        <div class="card-body">
            @if($menus->count() > 0)
                <div class="row">
                    @foreach($menus as $menu)
                        <div class="col-lg-6 col-xl-4 mb-4">
                            <div class="card h-100 {{ $menu->actif ? '' : 'text-muted' }}">
                                @if($menu->image_url)
                                    <img src="{{ $menu->image_url }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $menu->getNom() }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-book fa-3x text-muted"></i>
                                    </div>
                                @endif
                                
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0">{{ $menu->getNom() }}</h5>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('franchise.menus.show', $menu) }}">
                                                        <i class="fas fa-eye me-2"></i>Voir détails
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('franchise.menus.plats.index', $menu) }}">
                                                        <i class="fas fa-utensils me-2"></i>Gérer les plats
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('franchise.menus.edit', $menu) }}">
                                                        <i class="fas fa-edit me-2"></i>Modifier
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('franchise.menus.toggle-status', $menu) }}" method="POST" class="dropdown-item p-0">
                                                        @csrf
                                                        <button type="submit" class="btn btn-link dropdown-item">
                                                            @if($menu->actif)
                                                                <i class="fas fa-eye-slash me-2"></i>Désactiver
                                                            @else
                                                                <i class="fas fa-eye me-2"></i>Activer
                                                            @endif
                                                        </button>
                                                    </form>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('franchise.menus.destroy', $menu) }}" method="POST" class="dropdown-item p-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-link dropdown-item text-danger" 
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce menu et tous ses plats ?')">
                                                            <i class="fas fa-trash me-2"></i>Supprimer
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    @if($menu->getDescription())
                                        <p class="card-text text-muted small">{{ Str::limit($menu->getDescription(), 100) }}</p>
                                    @endif
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge {{ $menu->actif ? 'bg-success' : 'bg-secondary' }}">
                                                <i class="fas fa-{{ $menu->actif ? 'check' : 'times' }} me-1"></i>
                                                {{ $menu->actif ? 'Actif' : 'Inactif' }}
                                            </span>
                                            <small class="text-muted">Ordre: {{ $menu->ordre }}</small>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-utensils me-1"></i>
                                                {{ $menu->plats->count() }} plat(s)
                                            </small>
                                            <small class="text-success">
                                                <i class="fas fa-check me-1"></i>
                                                {{ $menu->plats->where('disponible', true)->count() }} disponible(s)
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-book fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucun menu trouvé</p>
                    <a href="{{ route('franchise.menus.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Créer mon premier menu
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
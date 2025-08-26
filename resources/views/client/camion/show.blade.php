@extends('layouts.app')

@section('title', $camion->franchise->nom_entreprise ?? 'Food Truck')

@section('content')
<div class="container">
    <!-- En-tête du camion -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card" style="border: none; border-radius: 15px; overflow: hidden;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('client.home') }}">Accueil</a></li>
                                    <li class="breadcrumb-item active">{{ $camion->franchise->nom_entreprise ?? 'Food Truck' }}</li>
                                </ol>
                            </nav>
                            <h1 class="display-6 fw-bold mb-3">{{ $camion->franchise->nom_entreprise ?? 'Food Truck' }}</h1>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        {{ $camion->adresse_actuelle ?: $camion->ville_actuelle }}
                                    </p>
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-clock me-2"></i>
                                        {{ substr($camion->heure_ouverture, 0, 5) }} - {{ substr($camion->heure_fermeture, 0, 5) }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    @if($camion->franchise->telephone)
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-phone me-2"></i>
                                            <a href="tel:{{ $camion->franchise->telephone }}" class="text-decoration-none">
                                                {{ $camion->franchise->telephone }}
                                            </a>
                                        </p>
                                    @endif
                                    @if($camion->franchise->email)
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-envelope me-2"></i>
                                            <a href="mailto:{{ $camion->franchise->email }}" class="text-decoration-none">
                                                {{ $camion->franchise->email }}
                                            </a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            @if($isOpen)
                                <span class="badge bg-success fs-6 px-3 py-2 mb-2">
                                    <i class="fas fa-circle me-1" style="font-size: 0.7em;"></i>OUVERT
                                </span>
                            @else
                                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">
                                    <i class="fas fa-circle me-1" style="font-size: 0.7em;"></i>FERMÉ
                                </span>
                            @endif
                            <br>
                            @if($camion->latitude && $camion->longitude)
                                <button class="btn btn-outline-primary btn-sm" onclick="voirSurCarte({{ $camion->latitude }}, {{ $camion->longitude }}, '{{ addslashes($camion->franchise->nom_entreprise ?? 'Food Truck') }}')">
                                    <i class="fas fa-map-marked-alt me-1"></i>Voir sur la carte
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!$isOpen)
        <div class="alert alert-warning" role="alert">
            <i class="fas fa-clock me-2"></i>
            <strong>Ce food truck est actuellement fermé.</strong> 
            Il ouvre de {{ substr($camion->heure_ouverture, 0, 5) }} à {{ substr($camion->heure_fermeture, 0, 5) }}.
            Vous pouvez consulter le menu mais les commandes ne sont pas disponibles.
        </div>
    @endif

    <!-- Plats populaires -->
    @if($platsPopulaires->count() > 0)
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-star text-warning me-2"></i>Nos spécialités
            </h2>
            <div class="row">
                @foreach($platsPopulaires as $plat)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card plat-card h-100" style="border: none; border-radius: 15px; overflow: hidden;">
                            @if($plat->image_url)
                                <img src="{{ $plat->image_url }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $plat->getNom() }}">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-utensils fa-3x text-muted"></i>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0 fw-bold">{{ $plat->getNom() }}</h6>
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-star me-1"></i>Populaire
                                    </span>
                                </div>
                                <p class="card-text text-muted small mb-3">{{ Str::limit($plat->getDescription(), 80) }}</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="h6 text-primary mb-0">{{ $plat->prix_format }}</span>
                                        @if($plat->temps_preparation)
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>{{ $plat->temps_preparation_format }}
                                            </small>
                                        @endif
                                    </div>
                                    
                                    @if($isOpen)
                                        <div class="row g-2 mb-2">
                                            <div class="col-4">
                                                <select class="form-select form-select-sm" id="quantite_{{ $plat->id }}">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <option value="{{ $i }}">{{ $i }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-8">
                                                <button class="btn btn-primary btn-sm w-100" onclick="ajouterAuPanier({{ $plat->id }}, {{ $camion->id }})">
                                                    <i class="fas fa-cart-plus me-1"></i>Ajouter
                                                </button>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control form-control-sm" id="notes_{{ $plat->id }}" placeholder="Notes spéciales..." maxlength="255">
                                    @else
                                        <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                            <i class="fas fa-clock me-1"></i>Indisponible
                                        </button>
                                    @endif
                                    
                                    <div class="d-flex flex-wrap gap-1 mt-2">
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
        </div>
    </div>
    @endif

    <!-- Menus complets -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-book me-2"></i>Notre carte complète
            </h2>
        </div>
    </div>

    @if($menus->count() > 0)
        @foreach($menus as $menu)
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card" style="border: none; border-radius: 15px;">
                        <div class="card-header bg-light" style="border-radius: 15px 15px 0 0;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1 fw-bold">{{ $menu->getNom() }}</h4>
                                    @if($menu->getDescription())
                                        <p class="text-muted mb-0">{{ $menu->getDescription() }}</p>
                                    @endif
                                </div>
                                @if($menu->image_url)
                                    <img src="{{ $menu->image_url }}" alt="{{ $menu->getNom() }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px;">
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            @if($menu->plats->count() > 0)
                                <div class="row">
                                    @foreach($menu->plats as $plat)
                                        <div class="col-lg-6 col-xl-4 mb-4">
                                            <div class="card plat-card h-100" style="border: 1px solid #eee; border-radius: 10px;">
                                                @if($plat->image_url)
                                                    <img src="{{ $plat->image_url }}" class="card-img-top" style="height: 150px; object-fit: cover;" alt="{{ $plat->getNom() }}">
                                                @endif
                                                <div class="card-body d-flex flex-column">
                                                    <h6 class="card-title fw-bold">{{ $plat->getNom() }}</h6>
                                                    <p class="card-text text-muted small mb-3">{{ Str::limit($plat->getDescription(), 60) }}</p>
                                                    
                                                    <div class="mt-auto">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <span class="h6 text-primary mb-0">{{ $plat->prix_format }}</span>
                                                            @if($plat->temps_preparation)
                                                                <small class="text-muted">
                                                                    <i class="fas fa-clock me-1"></i>{{ $plat->temps_preparation_format }}
                                                                </small>
                                                            @endif
                                                        </div>
                                                        
                                                        @if($isOpen)
                                                            <div class="row g-2 mb-2">
                                                                <div class="col-4">
                                                                    <select class="form-select form-select-sm" id="quantite_{{ $plat->id }}">
                                                                        @for($i = 1; $i <= 5; $i++)
                                                                            <option value="{{ $i }}">{{ $i }}</option>
                                                                        @endfor
                                                                    </select>
                                                                </div>
                                                                <div class="col-8">
                                                                    <button class="btn btn-primary btn-sm w-100" onclick="ajouterAuPanier({{ $plat->id }}, {{ $camion->id }})">
                                                                        <i class="fas fa-cart-plus me-1"></i>Ajouter
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <input type="text" class="form-control form-control-sm" id="notes_{{ $plat->id }}" placeholder="Notes spéciales..." maxlength="255">
                                                        @else
                                                            <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                                                <i class="fas fa-clock me-1"></i>Indisponible
                                                            </button>
                                                        @endif
                                                        
                                                        <div class="d-flex flex-wrap gap-1 mt-2">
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
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-utensils fa-2x mb-3"></i>
                                    <p>Aucun plat disponible dans ce menu pour le moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="row">
            <div class="col-12">
                <div class="card text-center py-5" style="border: none; border-radius: 15px;">
                    <div class="card-body">
                        <div class="text-muted mb-4">
                            <i class="fas fa-utensils fa-4x"></i>
                        </div>
                        <h4 class="text-muted mb-3">Menu en cours de préparation</h4>
                        <p class="text-muted">Ce food truck met à jour sa carte. Revenez bientôt !</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function voirSurCarte(lat, lng, nom) {
        const url = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}&query_place_id=${encodeURIComponent(nom)}`;
        window.open(url, '_blank');
    }
</script>
@endsection
@extends('layouts.franchise')

@section('title', 'Détails du plat')

@section('styles')
<style>
    .plat-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        padding: 2.5rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .plat-header::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    
    .detail-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .info-row {
        padding: 1rem 0;
        border-bottom: 1px solid #f1f3f4;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .badge-diet {
        display: inline-block;
        padding: 0.5rem 1rem;
        margin: 0.25rem;
        background: #e8f5e8;
        color: #28a745;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .badge-diet.vegan {
        background: #e8f5e8;
        color: #28a745;
    }
    
    .badge-diet.vegetarian {
        background: #fff3cd;
        color: #856404;
    }
    
    .badge-diet.gluten-free {
        background: #d1ecf1;
        color: #0c5460;
    }
    
    .badge-diet.popular {
        background: #fff3cd;
        color: #856404;
    }
    
    .plat-image {
        max-width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .price-display {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 1rem 2rem;
        font-size: 2rem;
        font-weight: bold;
        text-align: center;
        margin: 1rem 0;
    }
    
    .status-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .status-badge.available {
        background: #d4edda;
        color: #155724;
    }
    
    .status-badge.unavailable {
        background: #f8d7da;
        color: #721c24;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="plat-header">
                <div class="status-badge {{ $plat->disponible ? 'available' : 'unavailable' }}">
                    {{ $plat->disponible ? 'Disponible' : 'Non disponible' }}
                </div>
                
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1 class="display-5 fw-bold mb-3">{{ $plat->nom_fr }}</h1>
                        @if($plat->description_fr)
                            <p class="lead mb-4 opacity-90">{{ $plat->description_fr }}</p>
                        @endif
                        
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('franchise.menus.index') }}" class="text-white opacity-75">Menus</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('franchise.menus.show', $menu) }}" class="text-white opacity-75">{{ $menu->nom_fr }}</a>
                                </li>
                                <li class="breadcrumb-item text-white active">{{ $plat->nom_fr }}</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-lg-4 text-end d-none d-lg-block">
                        <i class="fas fa-utensils" style="font-size: 8rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Informations principales -->
                <div class="col-lg-8">
                    <div class="detail-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">
                                <i class="fas fa-info-circle me-2 text-primary"></i>Informations détaillées
                            </h5>
                            <div>
                                <a href="{{ route('franchise.menus.plats.edit', [$menu, $plat]) }}" class="btn btn-outline-primary me-2">
                                    <i class="fas fa-edit me-1"></i>Modifier
                                </a>
                                <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Retour
                                </a>
                            </div>
                        </div>
                        
                        <!-- Noms multilingues -->
                        @if($plat->nom_en || $plat->nom_es)
                            <div class="info-row">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Noms multilingues</strong>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="mb-1"><strong>🇫🇷 Français:</strong> {{ $plat->nom_fr }}</div>
                                        @if($plat->nom_en)
                                            <div class="mb-1"><strong>🇬🇧 Anglais:</strong> {{ $plat->nom_en }}</div>
                                        @endif
                                        @if($plat->nom_es)
                                            <div><strong>🇪🇸 Espagnol:</strong> {{ $plat->nom_es }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Descriptions -->
                        @if($plat->description_fr || $plat->description_en || $plat->description_es)
                            <div class="info-row">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Descriptions</strong>
                                    </div>
                                    <div class="col-md-8">
                                        @if($plat->description_fr)
                                            <div class="mb-2"><strong>🇫🇷 Français:</strong><br>{{ $plat->description_fr }}</div>
                                        @endif
                                        @if($plat->description_en)
                                            <div class="mb-2"><strong>🇬🇧 Anglais:</strong><br>{{ $plat->description_en }}</div>
                                        @endif
                                        @if($plat->description_es)
                                            <div><strong>🇪🇸 Espagnol:</strong><br>{{ $plat->description_es }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Ingrédients -->
                        @if($plat->ingredients_fr)
                            <div class="info-row">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Ingrédients</strong>
                                    </div>
                                    <div class="col-md-8">
                                        {{ $plat->ingredients_fr }}
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Informations nutritionnelles -->
                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Informations nutritionnelles</strong>
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        @if($plat->calories)
                                            <div class="col-sm-6">
                                                <i class="fas fa-fire text-orange me-1"></i>
                                                <strong>Calories:</strong> {{ $plat->calories }} kcal
                                            </div>
                                        @endif
                                        @if($plat->temps_preparation)
                                            <div class="col-sm-6">
                                                <i class="fas fa-clock text-info me-1"></i>
                                                <strong>Préparation:</strong> {{ $plat->temps_preparation }} min
                                            </div>
                                        @endif
                                    </div>
                                    
                                    @if($plat->allergenes)
                                        <div class="mt-2">
                                            <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                                            <strong>Allergènes:</strong> {{ $plat->allergenes }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Options diététiques -->
                        @if($plat->vegetarien || $plat->vegan || $plat->sans_gluten || $plat->populaire)
                            <div class="info-row">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Options & Labels</strong>
                                    </div>
                                    <div class="col-md-8">
                                        @if($plat->vegan)
                                            <span class="badge-diet vegan">
                                                <i class="fas fa-leaf me-1"></i>Vegan
                                            </span>
                                        @elseif($plat->vegetarien)
                                            <span class="badge-diet vegetarian">
                                                <i class="fas fa-seedling me-1"></i>Végétarien
                                            </span>
                                        @endif
                                        
                                        @if($plat->sans_gluten)
                                            <span class="badge-diet gluten-free">
                                                <i class="fas fa-wheat me-1"></i>Sans gluten
                                            </span>
                                        @endif
                                        
                                        @if($plat->populaire)
                                            <span class="badge-diet popular">
                                                <i class="fas fa-star me-1"></i>Plat populaire
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Informations techniques -->
                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Paramètres</strong>
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <strong>Type:</strong> 
                                            @switch($plat->type_plat)
                                                @case('entree')
                                                    <i class="fas fa-seedling text-success me-1"></i>Entrée
                                                    @break
                                                @case('plat')
                                                    <i class="fas fa-drumstick-bite text-primary me-1"></i>Plat principal
                                                    @break
                                                @case('dessert')
                                                    <i class="fas fa-ice-cream text-info me-1"></i>Dessert
                                                    @break
                                                @case('boisson')
                                                    <i class="fas fa-glass-cheers text-warning me-1"></i>Boisson
                                                    @break
                                                @default
                                                    <span class="text-muted">Non spécifié</span>
                                            @endswitch
                                        </div>
                                        <div class="col-sm-6">
                                            <strong>Ordre d'affichage:</strong> {{ $plat->ordre }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Prix -->
                    <div class="detail-card text-center">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-euro-sign me-2 text-success"></i>Prix
                        </h5>
                        <div class="price-display">
                            {{ number_format($plat->prix, 2, ',', ' ') }} €
                        </div>
                    </div>
                    
                    <!-- Image -->
                    @if($plat->image_url)
                        <div class="detail-card text-center">
                            <h5 class="fw-bold mb-3">
                                <i class="fas fa-image me-2 text-info"></i>Photo
                            </h5>
                            <img src="{{ $plat->image_url }}" alt="{{ $plat->nom_fr }}" class="plat-image">
                        </div>
                    @endif
                    
                    <!-- Actions rapides -->
                    <div class="detail-card">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-tools me-2 text-warning"></i>Actions rapides
                        </h5>
                        
                        <div class="d-grid gap-2">
                            <form method="POST" action="{{ route('franchise.menus.plats.toggle-disponibilite', [$menu, $plat]) }}">
                                @csrf
                                <button type="submit" class="btn {{ $plat->disponible ? 'btn-warning' : 'btn-success' }} w-100">
                                    <i class="fas fa-{{ $plat->disponible ? 'eye-slash' : 'eye' }} me-2"></i>
                                    {{ $plat->disponible ? 'Masquer' : 'Rendre disponible' }}
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('franchise.menus.plats.toggle-populaire', [$menu, $plat]) }}">
                                @csrf
                                <button type="submit" class="btn {{ $plat->populaire ? 'btn-outline-warning' : 'btn-warning' }} w-100">
                                    <i class="fas fa-star me-2"></i>
                                    {{ $plat->populaire ? 'Retirer de "Populaire"' : 'Marquer "Populaire"' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
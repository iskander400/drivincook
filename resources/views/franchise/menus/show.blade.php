@extends('layouts.franchise')

@section('title', 'Détails Menu')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">{{ $menu->getNom() }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.menus.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Retour aux menus
            </a>
            <a href="{{ route('franchise.menus.edit', $menu) }}" class="btn btn-outline-warning me-2">
                <i class="fas fa-edit me-2"></i>Modifier
            </a>
            <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-primary">
                <i class="fas fa-utensils me-2"></i>Gérer les plats
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informations du menu -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du menu</h6>
                </div>
                <div class="card-body">
                    @if($menu->image_url)
                        <div class="text-center mb-4">
                            <img src="{{ $menu->image_url }}" class="img-fluid rounded" style="max-height: 300px;" alt="{{ $menu->getNom() }}">
                        </div>
                    @endif

                    <!-- Onglets de langues -->
                    <ul class="nav nav-tabs mb-3" id="langueTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="fr-tab" data-bs-toggle="tab" data-bs-target="#fr" type="button" role="tab">
                                🇫🇷 Français
                            </button>
                        </li>
                        @if($menu->nom_en || $menu->description_en)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="en-tab" data-bs-toggle="tab" data-bs-target="#en" type="button" role="tab">
                                🇬🇧 English
                            </button>
                        </li>
                        @endif
                        @if($menu->nom_es || $menu->description_es)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="es-tab" data-bs-toggle="tab" data-bs-target="#es" type="button" role="tab">
                                🇪🇸 Español
                            </button>
                        </li>
                        @endif
                    </ul>

                    <div class="tab-content" id="langueTabs">
                        <!-- Français -->
                        <div class="tab-pane fade show active" id="fr" role="tabpanel">
                            <h4 class="mb-3">{{ $menu->nom_fr ?: 'Non défini' }}</h4>
                            @if($menu->description_fr)
                                <p class="text-muted">{{ $menu->description_fr }}</p>
                            @else
                                <p class="text-muted fst-italic">Aucune description en français</p>
                            @endif
                        </div>

                        <!-- English -->
                        @if($menu->nom_en || $menu->description_en)
                        <div class="tab-pane fade" id="en" role="tabpanel">
                            <h4 class="mb-3">{{ $menu->nom_en ?: 'Not defined' }}</h4>
                            @if($menu->description_en)
                                <p class="text-muted">{{ $menu->description_en }}</p>
                            @else
                                <p class="text-muted fst-italic">No English description</p>
                            @endif
                        </div>
                        @endif

                        <!-- Español -->
                        @if($menu->nom_es || $menu->description_es)
                        <div class="tab-pane fade" id="es" role="tabpanel">
                            <h4 class="mb-3">{{ $menu->nom_es ?: 'No definido' }}</h4>
                            @if($menu->description_es)
                                <p class="text-muted">{{ $menu->description_es }}</p>
                            @else
                                <p class="text-muted fst-italic">Sin descripción en español</p>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Liste des plats -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Plats du menu ({{ $menu->plats->count() }})</h6>
                    <a href="{{ route('franchise.menus.plats.create', $menu) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i>Ajouter un plat
                    </a>
                </div>
                <div class="card-body">
                    @if($menu->plats->count() > 0)
                        <div class="row">
                            @foreach($menu->plats->sortBy('ordre') as $plat)
                                <div class="col-lg-6 mb-3">
                                    <div class="card h-100 {{ $plat->disponible ? '' : 'text-muted' }}">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="card-title mb-0">{{ $plat->getNom() }}</h6>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge {{ $plat->disponible ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $plat->disponible ? 'Disponible' : 'Indisponible' }}
                                                    </span>
                                                    @if($plat->populaire)
                                                        <span class="badge bg-warning">
                                                            <i class="fas fa-star"></i> Populaire
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            @if($plat->getDescription())
                                                <p class="card-text text-muted small">{{ Str::limit($plat->getDescription(), 80) }}</p>
                                            @endif
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="h6 text-primary mb-0">{{ $plat->prix_format }}</span>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('franchise.menus.plats.show', [$menu, $plat]) }}" class="btn btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('franchise.menus.plats.edit', [$menu, $plat]) }}" class="btn btn-outline-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            
                                            <div class="mt-2">
                                                @if($plat->vegetarien)
                                                    <span class="badge bg-success me-1">Végétarien</span>
                                                @endif
                                                @if($plat->vegan)
                                                    <span class="badge bg-success me-1">Vegan</span>
                                                @endif
                                                @if($plat->sans_gluten)
                                                    <span class="badge bg-info me-1">Sans gluten</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun plat dans ce menu</p>
                            <a href="{{ route('franchise.menus.plats.create', $menu) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Ajouter le premier plat
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Statistiques du menu -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-chart-pie me-2"></i>Statistiques
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border-end">
                                <div class="h4 text-primary mb-0">{{ $menu->plats->count() }}</div>
                                <small class="text-muted">Total plats</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="h4 text-success mb-0">{{ $menu->plats->where('disponible', true)->count() }}</div>
                            <small class="text-muted">Disponibles</small>
                        </div>
                        <div class="col-6">
                            <div class="border-end">
                                <div class="h4 text-warning mb-0">{{ $menu->plats->where('populaire', true)->count() }}</div>
                                <small class="text-muted">Populaires</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="h4 text-info mb-0">{{ $menu->plats->where('vegetarien', true)->count() }}</div>
                            <small class="text-muted">Végétariens</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paramètres du menu -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">
                        <i class="fas fa-cogs me-2"></i>Paramètres
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Statut :</strong>
                        <span class="badge {{ $menu->actif ? 'bg-success' : 'bg-secondary' }} ms-2">
                            <i class="fas fa-{{ $menu->actif ? 'check' : 'times' }} me-1"></i>
                            {{ $menu->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Ordre d'affichage :</strong>
                        <span class="text-muted ms-2">{{ $menu->ordre }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Créé le :</strong>
                        <span class="text-muted ms-2">{{ $menu->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Dernière modification :</strong>
                        <span class="text-muted ms-2">{{ $menu->updated_at->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-bolt me-2"></i>Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <form action="{{ route('franchise.menus.toggle-status', $menu) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-{{ $menu->actif ? 'warning' : 'success' }} w-100">
                                @if($menu->actif)
                                    <i class="fas fa-eye-slash me-2"></i>Désactiver le menu
                                @else
                                    <i class="fas fa-eye me-2"></i>Activer le menu
                                @endif
                            </button>
                        </form>
                        
                        <form action="{{ route('franchise.menus.destroy', $menu) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce menu et tous ses plats ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-2"></i>Supprimer le menu
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
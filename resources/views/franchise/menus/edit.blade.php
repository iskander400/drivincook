@extends('layouts.franchise')

@section('title', 'Modifier Menu')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Modifier Menu</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.menus.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Retour aux menus
            </a>
            <a href="{{ route('franchise.menus.show', $menu) }}" class="btn btn-outline-info">
                <i class="fas fa-eye me-2"></i>Voir détails
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du menu</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('franchise.menus.update', $menu) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Onglets de langues -->
                        <ul class="nav nav-tabs mb-3" id="langueTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="fr-tab" data-bs-toggle="tab" data-bs-target="#fr" type="button" role="tab">
                                    🇫🇷 Français
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="en-tab" data-bs-toggle="tab" data-bs-target="#en" type="button" role="tab">
                                    🇬🇧 English
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="es-tab" data-bs-toggle="tab" data-bs-target="#es" type="button" role="tab">
                                    🇪🇸 Español
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="langueTabs">
                            <!-- Français -->
                            <div class="tab-pane fade show active" id="fr" role="tabpanel">
                                <div class="mb-3">
                                    <label for="nom_fr" class="form-label">
                                        <i class="fas fa-tag text-primary"></i> Nom du menu (Français) <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('nom_fr') is-invalid @enderror" 
                                           id="nom_fr" name="nom_fr" value="{{ old('nom_fr', $menu->nom_fr) }}" required>
                                    @error('nom_fr')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description_fr" class="form-label">
                                        <i class="fas fa-align-left text-secondary"></i> Description (Français)
                                    </label>
                                    <textarea class="form-control @error('description_fr') is-invalid @enderror" 
                                              id="description_fr" name="description_fr" rows="3">{{ old('description_fr', $menu->description_fr) }}</textarea>
                                    @error('description_fr')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- English -->
                            <div class="tab-pane fade" id="en" role="tabpanel">
                                <div class="mb-3">
                                    <label for="nom_en" class="form-label">
                                        <i class="fas fa-tag text-primary"></i> Menu Name (English)
                                    </label>
                                    <input type="text" class="form-control @error('nom_en') is-invalid @enderror" 
                                           id="nom_en" name="nom_en" value="{{ old('nom_en', $menu->nom_en) }}">
                                    @error('nom_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description_en" class="form-label">
                                        <i class="fas fa-align-left text-secondary"></i> Description (English)
                                    </label>
                                    <textarea class="form-control @error('description_en') is-invalid @enderror" 
                                              id="description_en" name="description_en" rows="3">{{ old('description_en', $menu->description_en) }}</textarea>
                                    @error('description_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Español -->
                            <div class="tab-pane fade" id="es" role="tabpanel">
                                <div class="mb-3">
                                    <label for="nom_es" class="form-label">
                                        <i class="fas fa-tag text-primary"></i> Nombre del menú (Español)
                                    </label>
                                    <input type="text" class="form-control @error('nom_es') is-invalid @enderror" 
                                           id="nom_es" name="nom_es" value="{{ old('nom_es', $menu->nom_es) }}">
                                    @error('nom_es')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description_es" class="form-label">
                                        <i class="fas fa-align-left text-secondary"></i> Descripción (Español)
                                    </label>
                                    <textarea class="form-control @error('description_es') is-invalid @enderror" 
                                              id="description_es" name="description_es" rows="3">{{ old('description_es', $menu->description_es) }}</textarea>
                                    @error('description_es')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Paramètres généraux -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="image_url" class="form-label">
                                        <i class="fas fa-image text-info"></i> URL de l'image
                                    </label>
                                    <input type="url" class="form-control @error('image_url') is-invalid @enderror" 
                                           id="image_url" name="image_url" value="{{ old('image_url', $menu->image_url) }}"
                                           placeholder="https://exemple.com/image.jpg">
                                    @error('image_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="ordre" class="form-label">
                                        <i class="fas fa-sort-numeric-up text-warning"></i> Ordre d'affichage <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control @error('ordre') is-invalid @enderror" 
                                           id="ordre" name="ordre" value="{{ old('ordre', $menu->ordre) }}" min="0" required>
                                    @error('ordre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Plus le nombre est petit, plus le menu apparaîtra en haut</small>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-toggle-on text-success"></i> Statut
                                    </label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="actif" name="actif" value="1" 
                                               {{ old('actif', $menu->actif) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="actif">
                                            Menu actif (visible pour les clients)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('franchise.menus.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Mettre à jour le menu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Aperçu actuel -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-eye me-2"></i>Aperçu actuel
                    </h6>
                </div>
                <div class="card-body">
                    @if($menu->image_url)
                        <img src="{{ $menu->image_url }}" class="img-fluid rounded mb-3" alt="{{ $menu->getNom() }}">
                    @endif
                    <h5 class="card-title">{{ $menu->getNom() }}</h5>
                    @if($menu->getDescription())
                        <p class="card-text text-muted">{{ $menu->getDescription() }}</p>
                    @endif
                    <div class="d-flex justify-content-between">
                        <span class="badge {{ $menu->actif ? 'bg-success' : 'bg-secondary' }}">
                            {{ $menu->actif ? 'Actif' : 'Inactif' }}
                        </span>
                        <small class="text-muted">{{ $menu->plats->count() }} plat(s)</small>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-bolt me-2"></i>Actions rapides
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-outline-primary">
                            <i class="fas fa-utensils me-2"></i>Gérer les plats
                        </a>
                        <form action="{{ route('franchise.menus.toggle-status', $menu) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-{{ $menu->actif ? 'warning' : 'success' }} w-100">
                                @if($menu->actif)
                                    <i class="fas fa-eye-slash me-2"></i>Désactiver le menu
                                @else
                                    <i class="fas fa-eye me-2"></i>Activer le menu
                                @endif
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
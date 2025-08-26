@extends('layouts.franchise')

@section('title', 'Modifier le plat')

@section('styles')
<style>
    .form-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 2rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .form-control {
        border: 2px solid #f1f3f4;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .btn-save {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        border-radius: 10px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        color: white;
    }
    
    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border: none;
        color: white;
        border-radius: 10px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        color: white;
    }
    
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .plat-image {
        max-width: 200px;
        max-height: 150px;
        border-radius: 10px;
        object-fit: cover;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Modifier le plat</h1>
                    <p class="text-muted">Menu : {{ $menu->nom_fr }}</p>
                </div>
                <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour aux plats
                </a>
            </div>

            <!-- Formulaire -->
            <div class="form-container">
                <form method="POST" action="{{ route('franchise.menus.plats.update', [$menu, $plat]) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Informations de base -->
                        <div class="col-lg-8">
                            <h5 class="mb-3">
                                <i class="fas fa-info-circle me-2 text-primary"></i>Informations générales
                            </h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom du plat (Français) *</label>
                                    <input type="text" class="form-control" name="nom_fr" value="{{ old('nom_fr', $plat->nom_fr) }}" required>
                                    @error('nom_fr')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prix (€) *</label>
                                    <input type="number" class="form-control" name="prix" value="{{ old('prix', $plat->prix) }}" step="0.01" min="0" required>
                                    @error('prix')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom anglais</label>
                                    <input type="text" class="form-control" name="nom_en" value="{{ old('nom_en', $plat->nom_en) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom espagnol</label>
                                    <input type="text" class="form-control" name="nom_es" value="{{ old('nom_es', $plat->nom_es) }}">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Description (Français)</label>
                                <textarea class="form-control" name="description_fr" rows="3">{{ old('description_fr', $plat->description_fr) }}</textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Description anglaise</label>
                                    <textarea class="form-control" name="description_en" rows="2">{{ old('description_en', $plat->description_en) }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Description espagnole</label>
                                    <textarea class="form-control" name="description_es" rows="2">{{ old('description_es', $plat->description_es) }}</textarea>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ingrédients (Français)</label>
                                <textarea class="form-control" name="ingredients_fr" rows="2" placeholder="Ex: Tomates, Mozzarella, Basilic...">{{ old('ingredients_fr', $plat->ingredients_fr) }}</textarea>
                            </div>
                        </div>
                        
                        <!-- Options et paramètres -->
                        <div class="col-lg-4">
                            <h5 class="mb-3">
                                <i class="fas fa-cog me-2 text-success"></i>Paramètres
                            </h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Type de plat</label>
                                <select class="form-control" name="type_plat">
                                    <option value="">Sélectionner...</option>
                                    <option value="entree" {{ old('type_plat', $plat->type_plat) === 'entree' ? 'selected' : '' }}>Entrée</option>
                                    <option value="plat" {{ old('type_plat', $plat->type_plat) === 'plat' ? 'selected' : '' }}>Plat principal</option>
                                    <option value="dessert" {{ old('type_plat', $plat->type_plat) === 'dessert' ? 'selected' : '' }}>Dessert</option>
                                    <option value="boisson" {{ old('type_plat', $plat->type_plat) === 'boisson' ? 'selected' : '' }}>Boisson</option>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Temps prep. (min)</label>
                                    <input type="number" class="form-control" name="temps_preparation" value="{{ old('temps_preparation', $plat->temps_preparation) }}" min="1">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Calories</label>
                                    <input type="number" class="form-control" name="calories" value="{{ old('calories', $plat->calories) }}" min="0">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ordre d'affichage</label>
                                <input type="number" class="form-control" name="ordre" value="{{ old('ordre', $plat->ordre) }}" min="1">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">URL de l'image</label>
                                <input type="url" class="form-control" name="image_url" value="{{ old('image_url', $plat->image_url) }}" placeholder="https://...">
                                @if($plat->image_url)
                                    <div class="mt-2">
                                        <img src="{{ $plat->image_url }}" alt="{{ $plat->nom_fr }}" class="plat-image">
                                    </div>
                                @endif
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Allergènes</label>
                                <input type="text" class="form-control" name="allergenes" value="{{ old('allergenes', $plat->allergenes) }}" placeholder="Ex: Gluten, Lactose...">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Options spéciales -->
                    <hr class="my-4">
                    <h5 class="mb-3">
                        <i class="fas fa-leaf me-2 text-success"></i>Options diététiques
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="vegetarien" id="vegetarien" value="1" {{ old('vegetarien', $plat->vegetarien) ? 'checked' : '' }}>
                                <label class="form-check-label" for="vegetarien">
                                    <i class="fas fa-seedling text-success me-1"></i>Végétarien
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="vegan" id="vegan" value="1" {{ old('vegan', $plat->vegan) ? 'checked' : '' }}>
                                <label class="form-check-label" for="vegan">
                                    <i class="fas fa-leaf text-success me-1"></i>Vegan
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sans_gluten" id="sans_gluten" value="1" {{ old('sans_gluten', $plat->sans_gluten) ? 'checked' : '' }}>
                                <label class="form-check-label" for="sans_gluten">
                                    <i class="fas fa-wheat text-warning me-1"></i>Sans gluten
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="populaire" id="populaire" value="1" {{ old('populaire', $plat->populaire) ? 'checked' : '' }}>
                                <label class="form-check-label" for="populaire">
                                    <i class="fas fa-star text-warning me-1"></i>Plat populaire
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status -->
                    <hr class="my-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="disponible" id="disponible" value="1" {{ old('disponible', $plat->disponible) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="disponible">
                                    Plat disponible
                                </label>
                                <div class="form-text">Le plat sera visible pour les clients</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons -->
                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <button type="button" class="btn-delete" onclick="if(confirm('Êtes-vous sûr de vouloir supprimer ce plat ?')) document.getElementById('deleteForm').submit()">
                                <i class="fas fa-trash me-2"></i>Supprimer
                            </button>
                        </div>
                        <div>
                            <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-outline-secondary me-2">
                                Annuler
                            </a>
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save me-2"></i>Sauvegarder
                            </button>
                        </div>
                    </div>
                </form>
                
                <!-- Formulaire de suppression séparé -->
                <form id="deleteForm" method="POST" action="{{ route('franchise.menus.plats.destroy', [$menu, $plat]) }}" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
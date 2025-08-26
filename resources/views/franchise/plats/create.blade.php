@extends('layouts.franchise')

@section('title', 'Ajouter un plat')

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
    
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .badge-option {
        display: inline-block;
        padding: 0.5rem 1rem;
        margin: 0.25rem;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .badge-option:hover, .badge-option.active {
        background: #667eea;
        color: white;
        border-color: #667eea;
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
                    <h1 class="h3 fw-bold text-dark mb-1">Ajouter un plat</h1>
                    <p class="text-muted">Menu : {{ $menu->nom_fr }}</p>
                </div>
                <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour aux plats
                </a>
            </div>

            <!-- Formulaire -->
            <div class="form-container">
                <form method="POST" action="{{ route('franchise.menus.plats.store', $menu) }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <!-- Informations de base -->
                        <div class="col-lg-8">
                            <h5 class="mb-3">
                                <i class="fas fa-info-circle me-2 text-primary"></i>Informations générales
                            </h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom du plat (Français) *</label>
                                    <input type="text" class="form-control" name="nom_fr" value="{{ old('nom_fr') }}" required>
                                    @error('nom_fr')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prix (€) *</label>
                                    <input type="number" class="form-control" name="prix" value="{{ old('prix') }}" step="0.01" min="0" required>
                                    @error('prix')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom anglais</label>
                                    <input type="text" class="form-control" name="nom_en" value="{{ old('nom_en') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom espagnol</label>
                                    <input type="text" class="form-control" name="nom_es" value="{{ old('nom_es') }}">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Description (Français)</label>
                                <textarea class="form-control" name="description_fr" rows="3">{{ old('description_fr') }}</textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Description anglaise</label>
                                    <textarea class="form-control" name="description_en" rows="2">{{ old('description_en') }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Description espagnole</label>
                                    <textarea class="form-control" name="description_es" rows="2">{{ old('description_es') }}</textarea>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ingrédients (Français)</label>
                                <textarea class="form-control" name="ingredients_fr" rows="2" placeholder="Ex: Tomates, Mozzarella, Basilic...">{{ old('ingredients_fr') }}</textarea>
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
                                    <option value="entree" {{ old('type_plat') === 'entree' ? 'selected' : '' }}>Entrée</option>
                                    <option value="plat" {{ old('type_plat') === 'plat' ? 'selected' : '' }}>Plat principal</option>
                                    <option value="dessert" {{ old('type_plat') === 'dessert' ? 'selected' : '' }}>Dessert</option>
                                    <option value="boisson" {{ old('type_plat') === 'boisson' ? 'selected' : '' }}>Boisson</option>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Temps prep. (min)</label>
                                    <input type="number" class="form-control" name="temps_preparation" value="{{ old('temps_preparation') }}" min="1">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Calories</label>
                                    <input type="number" class="form-control" name="calories" value="{{ old('calories') }}" min="0">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ordre d'affichage</label>
                                <input type="number" class="form-control" name="ordre" value="{{ old('ordre', 1) }}" min="1">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">URL de l'image</label>
                                <input type="url" class="form-control" name="image_url" value="{{ old('image_url') }}" placeholder="https://...">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Allergènes</label>
                                <input type="text" class="form-control" name="allergenes" value="{{ old('allergenes') }}" placeholder="Ex: Gluten, Lactose...">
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
                                <input class="form-check-input" type="checkbox" name="vegetarien" id="vegetarien" value="1" {{ old('vegetarien') ? 'checked' : '' }}>
                                <label class="form-check-label" for="vegetarien">
                                    <i class="fas fa-seedling text-success me-1"></i>Végétarien
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="vegan" id="vegan" value="1" {{ old('vegan') ? 'checked' : '' }}>
                                <label class="form-check-label" for="vegan">
                                    <i class="fas fa-leaf text-success me-1"></i>Vegan
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sans_gluten" id="sans_gluten" value="1" {{ old('sans_gluten') ? 'checked' : '' }}>
                                <label class="form-check-label" for="sans_gluten">
                                    <i class="fas fa-wheat text-warning me-1"></i>Sans gluten
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="populaire" id="populaire" value="1" {{ old('populaire') ? 'checked' : '' }}>
                                <label class="form-check-label" for="populaire">
                                    <i class="fas fa-star text-warning me-1"></i>Plat populaire
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Produits requis -->
                    <hr class="my-4">
                    <h5 class="mb-3">
                        <i class="fas fa-box me-2 text-info"></i>Produits nécessaires
                    </h5>
                    
                    <div class="mb-3">
                        <div class="form-text mb-3">
                            Sélectionnez les produits de votre stock nécessaires à la préparation de ce plat.
                            Seuls les produits disponibles en stock sont affichés.
                        </div>
                        
                        <div id="produits-container">
                            <div class="produit-row mb-3">
                                <div class="row">
                                    <div class="col-md-8">
                                        <label class="form-label">Produit</label>
                                        <select class="form-control" name="produits[]">
                                            <option value="">Sélectionner un produit...</option>
                                            @foreach($produits as $produit)
                                                @php
                                                    $stock = $produit->stocks->first();
                                                    $stockDisponible = $stock ? $stock->quantite_disponible : 0;
                                                @endphp
                                                @if($stockDisponible > 0)
                                                    <option value="{{ $produit->id }}" data-stock="{{ $stockDisponible }}">
                                                        {{ $produit->nom }} (Stock: {{ $stockDisponible }} {{ $produit->unite_mesure }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Quantité requise</label>
                                        <input type="number" class="form-control" name="quantites[]" value="1" min="0.001" step="0.001">
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-produit" style="display: none;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" id="add-produit" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>Ajouter un produit
                        </button>
                        
                        @error('produits')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Status -->
                    <hr class="my-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="disponible" id="disponible" value="1" {{ old('disponible', true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="disponible">
                                    Plat disponible
                                </label>
                                <div class="form-text">Le plat sera visible pour les clients</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons -->
                    <div class="text-end mt-4">
                        <a href="{{ route('franchise.menus.plats.index', $menu) }}" class="btn btn-outline-secondary me-2">
                            Annuler
                        </a>
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save me-2"></i>Créer le plat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const produitsContainer = document.getElementById('produits-container');
    const addProduitBtn = document.getElementById('add-produit');
    
    // Options des produits pour les nouveaux selects
    const produitsOptions = `
        <option value="">Sélectionner un produit...</option>
        @foreach($produits as $produit)
            @php
                $stock = $produit->stocks->first();
                $stockDisponible = $stock ? $stock->quantite_disponible : 0;
            @endphp
            @if($stockDisponible > 0)
                <option value="{{ $produit->id }}" data-stock="{{ $stockDisponible }}">
                    {{ $produit->nom }} (Stock: {{ $stockDisponible }} {{ $produit->unite_mesure }})
                </option>
            @endif
        @endforeach
    `;
    
    // Fonction pour mettre à jour l'affichage des boutons de suppression
    function updateRemoveButtons() {
        const rows = produitsContainer.querySelectorAll('.produit-row');
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-produit');
            removeBtn.style.display = rows.length > 1 ? 'block' : 'none';
        });
    }
    
    // Ajouter un nouveau produit
    addProduitBtn.addEventListener('click', function() {
        const newRow = document.createElement('div');
        newRow.className = 'produit-row mb-3';
        newRow.innerHTML = `
            <div class="row">
                <div class="col-md-8">
                    <label class="form-label">Produit</label>
                    <select class="form-control" name="produits[]">
                        ${produitsOptions}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Quantité requise</label>
                    <input type="number" class="form-control" name="quantites[]" value="1" min="0.001" step="0.001">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-produit">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        
        produitsContainer.appendChild(newRow);
        updateRemoveButtons();
        
        // Ajouter l'event listener pour le nouveau bouton de suppression
        newRow.querySelector('.remove-produit').addEventListener('click', function() {
            newRow.remove();
            updateRemoveButtons();
        });
    });
    
    // Event listener pour les boutons de suppression existants
    produitsContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-produit')) {
            e.target.closest('.produit-row').remove();
            updateRemoveButtons();
        }
    });
    
    // Validation côté client pour vérifier les stocks
    produitsContainer.addEventListener('change', function(e) {
        if (e.target.name === 'produits[]') {
            const select = e.target;
            const quantiteInput = select.closest('.row').querySelector('input[name="quantites[]"]');
            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption && selectedOption.dataset.stock) {
                const stockDisponible = parseFloat(selectedOption.dataset.stock);
                quantiteInput.max = stockDisponible;
                
                // Mettre à jour la quantité si elle dépasse le stock
                if (parseFloat(quantiteInput.value) > stockDisponible) {
                    quantiteInput.value = stockDisponible;
                }
            }
        }
    });
    
    // Validation pour les quantités
    produitsContainer.addEventListener('input', function(e) {
        if (e.target.name === 'quantites[]') {
            const quantiteInput = e.target;
            const select = quantiteInput.closest('.row').querySelector('select[name="produits[]"]');
            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption && selectedOption.dataset.stock) {
                const stockDisponible = parseFloat(selectedOption.dataset.stock);
                const quantiteSaisie = parseFloat(quantiteInput.value);
                
                if (quantiteSaisie > stockDisponible) {
                    quantiteInput.setCustomValidity(`La quantité ne peut pas dépasser le stock disponible (${stockDisponible})`);
                } else {
                    quantiteInput.setCustomValidity('');
                }
            }
        }
    });
    
    // Initialiser l'affichage des boutons
    updateRemoveButtons();
});
</script>
@endsection
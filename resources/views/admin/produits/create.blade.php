@extends('layouts.admin')

@section('title', 'Ajouter un produit')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Ajouter un produit</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du produit</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.produits.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="nom" class="form-label">Nom du produit *</label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                       id="nom" name="nom" value="{{ old('nom') }}" 
                                       placeholder="Burger DrivnCook" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="reference" class="form-label">Référence *</label>
                                <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                                       id="reference" name="reference" value="{{ old('reference') }}" 
                                       placeholder="BURG001" required>
                                @error('reference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Description détaillée du produit...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="categorie" class="form-label">Catégorie *</label>
                                <select class="form-control @error('categorie') is-invalid @enderror" id="categorie" name="categorie" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    <option value="entree" {{ old('categorie') == 'entree' ? 'selected' : '' }}>Entrée</option>
                                    <option value="plat" {{ old('categorie') == 'plat' ? 'selected' : '' }}>Plat</option>
                                    <option value="dessert" {{ old('categorie') == 'dessert' ? 'selected' : '' }}>Dessert</option>
                                    <option value="boisson" {{ old('categorie') == 'boisson' ? 'selected' : '' }}>Boisson</option>
                                    <option value="ingredient" {{ old('categorie') == 'ingredient' ? 'selected' : '' }}>Ingrédient</option>
                                </select>
                                @error('categorie')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="image" class="form-label">Image du produit</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Formats acceptés: JPEG, PNG, JPG, GIF (max: 2MB)</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="prix_unitaire" class="form-label">Prix unitaire (€) *</label>
                                <input type="number" step="0.01" min="0" class="form-control @error('prix_unitaire') is-invalid @enderror" 
                                       id="prix_unitaire" name="prix_unitaire" value="{{ old('prix_unitaire') }}" 
                                       placeholder="12.50" required>
                                @error('prix_unitaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="unite_mesure" class="form-label">Unité de mesure *</label>
                                <select class="form-control @error('unite_mesure') is-invalid @enderror" id="unite_mesure" name="unite_mesure" required>
                                    <option value="">Sélectionner une unité</option>
                                    <option value="pièce" {{ old('unite_mesure') == 'pièce' ? 'selected' : '' }}>Pièce</option>
                                    <option value="kg" {{ old('unite_mesure') == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                                    <option value="g" {{ old('unite_mesure') == 'g' ? 'selected' : '' }}>Gramme (g)</option>
                                    <option value="L" {{ old('unite_mesure') == 'L' ? 'selected' : '' }}>Litre (L)</option>
                                    <option value="mL" {{ old('unite_mesure') == 'mL' ? 'selected' : '' }}>Millilitre (mL)</option>
                                    <option value="m" {{ old('unite_mesure') == 'm' ? 'selected' : '' }}>Mètre (m)</option>
                                    <option value="cm" {{ old('unite_mesure') == 'cm' ? 'selected' : '' }}>Centimètre (cm)</option>
                                </select>
                                @error('unite_mesure')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="actif" name="actif" value="1" {{ old('actif', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="actif">
                                    Produit actif
                                </label>
                            </div>
                            <div class="form-text">Les produits inactifs ne sont pas visibles pour les franchisés</div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.produits.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Ajouter le produit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aide</h6>
                </div>
                <div class="card-body">
                    <h6>Informations obligatoires :</h6>
                    <ul class="small">
                        <li>Nom du produit</li>
                        <li>Référence unique</li>
                        <li>Catégorie</li>
                        <li>Prix unitaire</li>
                        <li>Unité de mesure</li>
                    </ul>
                    
                    <h6 class="mt-3">Catégories :</h6>
                    <ul class="small">
                        <li><span class="badge bg-info">Entrée</span> - Produits d'entrée</li>
                        <li><span class="badge bg-primary">Plat</span> - Plats principaux</li>
                        <li><span class="badge bg-warning">Dessert</span> - Desserts</li>
                        <li><span class="badge bg-secondary">Boisson</span> - Boissons</li>
                        <li><span class="badge bg-dark">Ingrédient</span> - Matières premières</li>
                    </ul>

                    <h6 class="mt-3">Conseils :</h6>
                    <ul class="small">
                        <li>Utilisez des références courtes et explicites</li>
                        <li>Ajoutez une image pour faciliter l'identification</li>
                        <li>Soyez précis sur l'unité de mesure</li>
                        <li>La description aide les franchisés à comprendre le produit</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Aperçu de l'image</h6>
                </div>
                <div class="card-body text-center">
                    <div id="image-preview" class="mb-3" style="display: none;">
                        <img id="preview-img" src="" alt="Aperçu" class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                    <div id="no-image" class="text-muted">
                        <i class="fas fa-image fa-3x mb-2"></i>
                        <p>Aucune image sélectionnée</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate reference from product name
    const nomInput = document.getElementById('nom');
    const referenceInput = document.getElementById('reference');
    
    nomInput.addEventListener('input', function() {
        if (!referenceInput.value) {
            const nom = this.value.toUpperCase()
                .replace(/[^A-Z0-9]/g, '')
                .substring(0, 6);
            if (nom) {
                referenceInput.value = nom + '001';
            }
        }
    });
    
    // Image preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const noImage = document.getElementById('no-image');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
                noImage.style.display = 'none';
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
            noImage.style.display = 'block';
        }
    });
    
    // Update unit based on category
    const categorieSelect = document.getElementById('categorie');
    const uniteSelect = document.getElementById('unite_mesure');
    
    categorieSelect.addEventListener('change', function() {
        if (!uniteSelect.value) {
            switch(this.value) {
                case 'entree':
                case 'plat':
                case 'dessert':
                    uniteSelect.value = 'pièce';
                    break;
                case 'boisson':
                    uniteSelect.value = 'mL';
                    break;
                case 'ingredient':
                    uniteSelect.value = 'g';
                    break;
            }
        }
    });
});
</script>
@endsection
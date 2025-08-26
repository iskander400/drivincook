@extends('layouts.franchise')

@section('title', 'Modifier Commande')

@section('content')
<style>
.form-check-custom {
    position: relative;
}

.form-check-custom .form-check-input {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
}

.form-check-custom .form-check-label {
    width: 100%;
}

.form-check-custom .card {
    transition: all 0.2s ease;
    border: 2px solid #e3e6f0;
}

.form-check-custom .form-check-input:checked + .form-check-label .card {
    border-color: #4e73df;
    background-color: rgba(78, 115, 223, 0.1);
}

.form-check-custom .card:hover {
    border-color: #4e73df;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}
</style>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Modifier Commande {{ $commande->numero_commande }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.commandes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour aux commandes
            </a>
        </div>
    </div>

    <form action="{{ route('franchise.commandes.update', $commande) }}" method="POST" id="commandeForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Sélection des produits -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Sélection des produits</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="text" id="searchProduit" class="form-control" placeholder="Rechercher un produit...">
                            </div>
                            <div class="col-md-6">
                                <select id="filterCategorie" class="form-control">
                                    <option value="">Toutes les catégories</option>
                                    @foreach($produits->unique('categorie') as $produit)
                                        <option value="{{ $produit->categorie }}">{{ $produit->categorie }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="produitsTable">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Catégorie</th>
                                        <th>Stock disponible</th>
                                        <th>Prix DrivnCook</th>
                                        <th>Prix libre</th>
                                        <th>Quantité</th>
                                        <th>Type d'achat</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($produits as $produit)
                                        <tr data-produit-id="{{ $produit->id }}" 
                                            data-nom="{{ strtolower($produit->nom) }}" 
                                            data-categorie="{{ $produit->categorie }}">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($produit->image)
                                                        <img src="{{ asset('storage/' . $produit->image) }}" 
                                                             alt="{{ $produit->nom }}" 
                                                             class="rounded me-2" 
                                                             style="width: 40px; height: 40px; object-fit: cover;">
                                                    @endif
                                                    <div>
                                                        <div class="font-weight-bold">{{ $produit->nom }}</div>
                                                        <small class="text-muted">{{ $produit->description }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $produit->categorie }}</td>
                                            <td>
                                                @if(isset($stock[$produit->id]))
                                                    <span class="badge {{ $stock[$produit->id]->quantite_disponible > 0 ? 'bg-success' : 'bg-danger' }}">
                                                        {{ $stock[$produit->id]->quantite_disponible }} {{ $produit->unite }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">Non disponible</span>
                                                @endif
                                            </td>
                                            <td class="text-success font-weight-bold">{{ number_format($produit->prix_franchise, 2) }}€</td>
                                            <td class="text-warning font-weight-bold">{{ number_format($produit->prix_libre, 2) }}€</td>
                                            <td>
                                                @php
                                                    $stockDisponible = isset($stock[$produit->id]) ? $stock[$produit->id]->quantite_disponible : 0;
                                                @endphp
                                                <input type="number" 
                                                       class="form-control quantite-input" 
                                                       min="0" 
                                                       max="{{ $stockDisponible }}"
                                                       value="0" 
                                                       data-produit-id="{{ $produit->id }}"
                                                       data-stock-max="{{ $stockDisponible }}"
                                                       style="width: 80px;">
                                            </td>
                                            <td>
                                                <select class="form-control type-achat-select" data-produit-id="{{ $produit->id }}" style="width: 120px;">
                                                    <option value="drivncook">DrivnCook</option>
                                                    <option value="libre">Libre</option>
                                                </select>
                                            </td>
                                            <td>
                                                <button type="button" 
                                                        class="btn btn-sm btn-primary add-to-cart" 
                                                        data-produit-id="{{ $produit->id }}"
                                                        data-nom="{{ $produit->nom }}"
                                                        data-prix-franchise="{{ $produit->prix_franchise }}"
                                                        data-prix-libre="{{ $produit->prix_libre }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Panier -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Panier de commande</h6>
                    </div>
                    <div class="card-body">
                        <div id="panier-items">
                            <div class="text-center text-muted py-4" id="panier-vide">
                                <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                <p>Votre panier est vide</p>
                            </div>
                        </div>
                        
                        <div class="border-top pt-3 mt-3" id="panier-resume" style="display: none;">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Achats DrivnCook:</span>
                                <span class="text-success font-weight-bold" id="total-drivncook">0.00€</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Achats libres:</span>
                                <span class="text-warning font-weight-bold" id="total-libre">0.00€</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2">
                                <strong>Total:</strong>
                                <strong id="total-commande">0.00€</strong>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">Ratio DrivnCook: <span id="ratio-drivncook" class="font-weight-bold">0%</span></small>
                                <div class="progress mt-1" style="height: 8px;">
                                    <div class="progress-bar" id="progress-ratio" role="progressbar" style="width: 0%"></div>
                                </div>
                                <div id="ratio-warning" class="alert alert-warning mt-2" style="display: none;">
                                    <small><i class="fas fa-exclamation-triangle"></i> Attention! Vous devez acheter au moins 80% chez DrivnCook.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations de livraison -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Informations de livraison</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Date de livraison souhaitée <span class="text-danger">*</span></label>
                            <input type="date" name="date_livraison_prevue" class="form-control @error('date_livraison_prevue') is-invalid @enderror" 
                                   value="{{ old('date_livraison_prevue', $commande->date_livraison_prevue ? $commande->date_livraison_prevue->format('Y-m-d') : '') }}" min="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                            @error('date_livraison_prevue')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Mode de livraison <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check form-check-custom">
                                        <input class="form-check-input" type="radio" name="mode_livraison" id="livraison_camion" value="livraison_camion" {{ old('mode_livraison', $commande->mode_livraison ?? 'livraison_camion') == 'livraison_camion' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="livraison_camion">
                                            <div class="card text-center h-100" style="cursor: pointer;">
                                                <div class="card-body">
                                                    <i class="fas fa-truck fa-2x text-primary mb-2"></i>
                                                    <h6 class="card-title">Livraison au camion</h6>
                                                    <p class="card-text small text-muted">Livraison directe à l'emplacement de votre camion</p>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-check-custom">
                                        <input class="form-check-input" type="radio" name="mode_livraison" id="retrait_entrepot" value="retrait_entrepot" {{ old('mode_livraison', $commande->mode_livraison) == 'retrait_entrepot' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="retrait_entrepot">
                                            <div class="card text-center h-100" style="cursor: pointer;">
                                                <div class="card-body">
                                                    <i class="fas fa-warehouse fa-2x text-success mb-2"></i>
                                                    <h6 class="card-title">Retrait à l'entrepôt</h6>
                                                    <p class="card-text small text-muted">Retrait à nos entrepôts DrivnCook</p>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('mode_livraison')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3" id="adresse_livraison_container" style="display: none;">
                            <label class="form-label">Adresse de livraison <span class="text-danger">*</span></label>
                            <textarea name="adresse_livraison" class="form-control @error('adresse_livraison') is-invalid @enderror" rows="2" placeholder="Adresse complète où livrer la commande...">{{ old('adresse_livraison', $commande->adresse_livraison) }}</textarea>
                            @error('adresse_livraison')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Indiquez l'adresse précise où notre livreur peut vous trouver avec votre camion.</small>
                        </div>
                        
                        <div class="mb-3" id="entrepot_retrait_container" style="display: none;">
                            <label class="form-label">Entrepôt de retrait <span class="text-danger">*</span></label>
                            <select name="entrepot_retrait_id" class="form-control @error('entrepot_retrait_id') is-invalid @enderror">
                                <option value="">Choisir un entrepôt</option>
                                @foreach($entrepots as $entrepot)
                                    <option value="{{ $entrepot->id }}" {{ old('entrepot_retrait_id', $commande->entrepot_retrait_id) == $entrepot->id ? 'selected' : '' }}>
                                        {{ $entrepot->nom }} - {{ $entrepot->ville }}
                                        @if($entrepot->adresse)
                                            <small class="text-muted">({{ $entrepot->adresse }})</small>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('entrepot_retrait_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Sélectionnez l'entrepôt où vous souhaitez récupérer votre commande.</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Notes (optionnel)</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Instructions spéciales, remarques...">{{ old('notes', $commande->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card shadow">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block" id="btn-commander">
                            <i class="fas fa-save me-2"></i>Sauvegarder les modifications
                        </button>
                        <a href="{{ route('franchise.commandes.index') }}" class="btn btn-outline-secondary btn-block mt-2">
                            Annuler
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Templates pour le panier -->
    <template id="panier-item-template">
        <div class="panier-item mb-2 p-2 border rounded" data-produit-id="">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <div class="font-weight-bold produit-nom"></div>
                    <small class="text-muted">
                        <span class="produit-quantite"></span> × <span class="produit-prix"></span>€
                        (<span class="produit-type"></span>)
                    </small>
                </div>
                <div class="text-right">
                    <div class="font-weight-bold produit-total"></div>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-item mt-1">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <input type="hidden" name="produits[][id]" class="input-id">
            <input type="hidden" name="produits[][quantite]" class="input-quantite">
            <input type="hidden" name="produits[][type_achat]" class="input-type">
        </div>
    </template>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    let panier = [];
    
    // Charger les éléments existants de la commande
    @if(isset($commande) && $commande->details)
        @foreach($commande->details as $detail)
            panier.push({
                id: {{ $detail->produit_id }},
                nom: '{{ addslashes($detail->produit->nom) }}',
                quantite: {{ $detail->quantite }},
                prix: {{ $detail->prix_unitaire }},
                total: {{ $detail->prix_total }},
                type_achat: '{{ $detail->type_achat }}'
            });
        @endforeach
        updatePanier();
    @endif
    
    // Recherche de produits
    $('#searchProduit').on('input', function() {
        filterProducts();
    });
    
    $('#filterCategorie').on('change', function() {
        filterProducts();
    });
    
    // Gestion du mode de livraison
    $('input[name="mode_livraison"]').on('change', function() {
        const modeLivraison = $(this).val();
        const adresseContainer = $('#adresse_livraison_container');
        const adresseField = $('textarea[name="adresse_livraison"]');
        
        if (modeLivraison === 'livraison_camion') {
            adresseContainer.show();
            adresseField.attr('required', true);
        } else {
            adresseContainer.hide();
            adresseField.attr('required', false);
            adresseField.val('');
        }
    });
    
    // Initialiser l'affichage selon la valeur sélectionnée au chargement
    const initialMode = $('input[name="mode_livraison"]:checked').val();
    if (initialMode === 'livraison_camion') {
        $('#adresse_livraison_container').show();
        $('textarea[name="adresse_livraison"]').attr('required', true);
    } else {
        $('#adresse_livraison_container').hide();
        $('textarea[name="adresse_livraison"]').attr('required', false);
    }
    
    function filterProducts() {
        const search = $('#searchProduit').val().toLowerCase();
        const categorie = $('#filterCategorie').val();
        
        $('#produitsTable tbody tr').each(function() {
            const nom = $(this).data('nom');
            const cat = $(this).data('categorie');
            const matchSearch = nom.includes(search);
            const matchCategorie = !categorie || cat === categorie;
            
            $(this).toggle(matchSearch && matchCategorie);
        });
    }
    
    // Debug: vérifier que jQuery fonctionne
    console.log('JavaScript chargé, jQuery version:', $.fn.jquery);
    console.log('Formulaire trouvé:', $('#commandeForm').length);
    console.log('Bouton commander trouvé:', $('#btn-commander').length);
    
    // Ajouter au panier
    $('.add-to-cart').on('click', function() {
        const produitId = $(this).data('produit-id');
        const nom = $(this).data('nom');
        const prixFranchise = parseFloat($(this).data('prix-franchise'));
        const prixLibre = parseFloat($(this).data('prix-libre'));
        const quantiteInput = $(`input[data-produit-id="${produitId}"].quantite-input`);
        const quantite = parseInt(quantiteInput.val());
        const stockMax = parseInt(quantiteInput.data('stock-max'));
        const typeAchat = $(`select[data-produit-id="${produitId}"].type-achat-select`).val();
        
        if (quantite <= 0) {
            alert('Veuillez saisir une quantité valide');
            return;
        }
        
        if (quantite > stockMax) {
            alert(`Stock insuffisant ! Quantité maximale disponible: ${stockMax}`);
            quantiteInput.val(stockMax);
            return;
        }
        
        const prix = typeAchat === 'drivncook' ? prixFranchise : prixLibre;
        const total = quantite * prix;
        
        // Vérifier si le produit existe déjà dans le panier
        const existingIndex = panier.findIndex(item => 
            item.id === produitId && item.type_achat === typeAchat
        );
        
        if (existingIndex >= 0) {
            panier[existingIndex].quantite += quantite;
            panier[existingIndex].total = panier[existingIndex].quantite * panier[existingIndex].prix;
        } else {
            panier.push({
                id: produitId,
                nom: nom,
                quantite: quantite,
                prix: prix,
                total: total,
                type_achat: typeAchat
            });
        }
        
        // Remettre à zéro les inputs
        $(`input[data-produit-id="${produitId}"].quantite-input`).val(0);
        
        updatePanier();
    });
    
    // Supprimer du panier
    $(document).on('click', '.remove-item', function() {
        const produitId = $(this).closest('.panier-item').data('produit-id');
        const typeAchat = $(this).closest('.panier-item').find('.input-type').val();
        
        panier = panier.filter(item => !(item.id == produitId && item.type_achat === typeAchat));
        updatePanier();
    });
    
    function updatePanier() {
        const panierContainer = $('#panier-items');
        const panierVide = $('#panier-vide');
        const panierResume = $('#panier-resume');
        const btnCommander = $('#btn-commander');
        
        // Vider le panier visuel
        panierContainer.find('.panier-item').remove();
        
        if (panier.length === 0) {
            panierVide.show();
            panierResume.hide();
            btnCommander.prop('disabled', true);
            return;
        }
        
        panierVide.hide();
        panierResume.show();
        btnCommander.prop('disabled', false);
        
        console.log('Bouton commander activé, panier contient:', panier.length, 'articles');
        
        let totalDrivnCook = 0;
        let totalLibre = 0;
        
        // Ajouter chaque item du panier
        panier.forEach((item, index) => {
            const template = document.getElementById('panier-item-template');
            const clone = template.content.cloneNode(true);
            
            $(clone).find('.panier-item').attr('data-produit-id', item.id);
            $(clone).find('.produit-nom').text(item.nom);
            $(clone).find('.produit-quantite').text(item.quantite);
            $(clone).find('.produit-prix').text(item.prix.toFixed(2));
            $(clone).find('.produit-type').text(item.type_achat === 'drivncook' ? 'DrivnCook' : 'Libre');
            $(clone).find('.produit-total').text(item.total.toFixed(2) + '€');
            
            // Utiliser un index pour créer un format correct: produits[0][id], produits[0][quantite], etc.
            $(clone).find('.input-id').attr('name', `produits[${index}][id]`).val(item.id);
            $(clone).find('.input-quantite').attr('name', `produits[${index}][quantite]`).val(item.quantite);
            $(clone).find('.input-type').attr('name', `produits[${index}][type_achat]`).val(item.type_achat);
            
            panierContainer.append(clone);
            
            if (item.type_achat === 'drivncook') {
                totalDrivnCook += item.total;
            } else {
                totalLibre += item.total;
            }
        });
        
        const totalCommande = totalDrivnCook + totalLibre;
        const ratioDrivnCook = totalCommande > 0 ? (totalDrivnCook / totalCommande) * 100 : 0;
        
        $('#total-drivncook').text(totalDrivnCook.toFixed(2) + '€');
        $('#total-libre').text(totalLibre.toFixed(2) + '€');
        $('#total-commande').text(totalCommande.toFixed(2) + '€');
        $('#ratio-drivncook').text(ratioDrivnCook.toFixed(1) + '%');
        
        // Mise à jour de la barre de progression
        const progressBar = $('#progress-ratio');
        const ratioWarning = $('#ratio-warning');
        
        progressBar.css('width', ratioDrivnCook + '%');
        
        if (ratioDrivnCook >= 80) {
            progressBar.removeClass('bg-danger bg-warning').addClass('bg-success');
            ratioWarning.hide();
        } else if (ratioDrivnCook >= 60) {
            progressBar.removeClass('bg-danger bg-success').addClass('bg-warning');
            ratioWarning.show();
        } else {
            progressBar.removeClass('bg-success bg-warning').addClass('bg-danger');
            ratioWarning.show();
        }
    }
    
    // Validation du formulaire
    $('#commandeForm').on('submit', function(e) {
        console.log('Formulaire soumis, panier:', panier);
        
        if (panier.length === 0) {
            e.preventDefault();
            alert('Veuillez ajouter au moins un produit à votre commande');
            return false;
        }
        
        const totalCommande = panier.reduce((sum, item) => sum + item.total, 0);
        const totalDrivnCook = panier
            .filter(item => item.type_achat === 'drivncook')
            .reduce((sum, item) => sum + item.total, 0);
        
        const ratio = totalCommande > 0 ? (totalDrivnCook / totalCommande) * 100 : 0;
        
        console.log('Ratio calculé:', ratio);
        
        if (ratio < 80) {
            if (!confirm('Attention ! Votre ratio d\'achat DrivnCook est de ' + ratio.toFixed(1) + '%. Vous devez acheter au moins 80% chez DrivnCook. Voulez-vous continuer ?')) {
                e.preventDefault();
                return false;
            }
        }
        
        console.log('Soumission du formulaire autorisée');
    });
    
    // Test simple du formulaire (débug uniquement)
    window.testFormSubmit = function() {
        console.log('Test de soumission du formulaire...');
        
        // Remplir la date de livraison (obligatoire)
        const dateInput = $('input[name="date_livraison_prevue"]');
        const dateFuture = new Date();
        dateFuture.setDate(dateFuture.getDate() + 7); // +7 jours
        const dateFormatted = dateFuture.toISOString().split('T')[0];
        dateInput.val(dateFormatted);
        console.log('Date de livraison définie:', dateFormatted);
        
        // Créer un produit avec un ID valide pour test
        panier = [{
            id: 1, // ID du Burger DrivnCook Classic
            nom: 'Burger DrivnCook Classic',
            quantite: 1,
            prix: 6.80, // Prix franchise calculé (8.5 * 0.8)
            total: 6.80,
            type_achat: 'drivncook'
        }];
        
        updatePanier();
        
        console.log('Panier de test créé, tentative de soumission...');
        console.log('Form action:', $('#commandeForm').attr('action'));
        console.log('Form method:', $('#commandeForm').attr('method'));
        console.log('CSRF token:', $('input[name="_token"]').val());
        
        // Afficher les données qui seront envoyées
        console.log('Données du formulaire:');
        $('#commandeForm').find('input, textarea, select').each(function() {
            if ($(this).attr('name') && $(this).val()) {
                console.log(`${$(this).attr('name')}: ${$(this).val()}`);
            }
        });
        
        // Forcer la soumission du formulaire
        document.getElementById('commandeForm').submit();
    };
    
    // Test avec vraie validation
    window.testRealSubmit = function() {
        console.log('Test avec validation complète...');
        
        // Remplir les données
        const dateInput = $('input[name="date_livraison_prevue"]');
        const dateFuture = new Date();
        dateFuture.setDate(dateFuture.getDate() + 7);
        const dateFormatted = dateFuture.toISOString().split('T')[0];
        dateInput.val(dateFormatted);
        
        // Créer panier avec un produit existant (ID 1 si il existe)
        panier = [{
            id: 1, // ID du Burger DrivnCook Classic
            nom: 'Burger DrivnCook Classic',
            quantite: 1,
            prix: 6.80, // Prix franchise calculé (8.5 * 0.8)
            total: 6.80,
            type_achat: 'drivncook'
        }];
        
        updatePanier();
        
        // Déclencher l'événement submit jQuery
        $('#commandeForm').trigger('submit');
    };
    
    console.log('Pour tester: tapez testFormSubmit() dans la console');
});
</script>
@endsection
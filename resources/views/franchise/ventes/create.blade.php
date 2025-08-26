@extends('layouts.franchise')

@section('title', 'Nouvelle Vente')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Nouvelle Vente</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.ventes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour aux ventes
            </a>
        </div>
    </div>

    <form action="{{ route('franchise.ventes.store') }}" method="POST" id="venteForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Informations de la vente -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Informations de la vente</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Date de vente <span class="text-danger">*</span></label>
                                    <input type="date" name="date_vente" class="form-control @error('date_vente') is-invalid @enderror" 
                                           value="{{ old('date_vente', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                                    @error('date_vente')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Mode de paiement <span class="text-danger">*</span></label>
                                    <select name="mode_paiement" class="form-control @error('mode_paiement') is-invalid @enderror" required>
                                        <option value="">Choisir un mode</option>
                                        <option value="especes" {{ old('mode_paiement') === 'especes' ? 'selected' : '' }}>Espèces</option>
                                        <option value="carte" {{ old('mode_paiement') === 'carte' ? 'selected' : '' }}>Carte</option>
                                        <option value="cheque" {{ old('mode_paiement') === 'cheque' ? 'selected' : '' }}>Chèque</option>
                                        <option value="virement" {{ old('mode_paiement') === 'virement' ? 'selected' : '' }}>Virement</option>
                                    </select>
                                    @error('mode_paiement')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nom du client (optionnel)</label>
                                    <input type="text" name="client_nom" class="form-control @error('client_nom') is-invalid @enderror" 
                                           value="{{ old('client_nom') }}" placeholder="Nom du client">
                                    @error('client_nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Téléphone (optionnel)</label>
                                    <input type="tel" name="client_telephone" class="form-control @error('client_telephone') is-invalid @enderror" 
                                           value="{{ old('client_telephone') }}" placeholder="Téléphone">
                                    @error('client_telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Notes (optionnel)</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Notes sur la vente...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Sélection des produits -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Sélection des produits</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <input type="text" id="searchProduit" class="form-control" placeholder="Rechercher un produit...">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="produitsTable">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Catégorie</th>
                                        <th>Prix suggéré</th>
                                        <th>Quantité</th>
                                        <th>Prix de vente</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($produits as $produit)
                                        <tr data-produit-id="{{ $produit->id }}" 
                                            data-nom="{{ strtolower($produit->nom) }}">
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
                                            <td class="text-success font-weight-bold">{{ number_format($produit->prix_unitaire, 2) }}€</td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control quantite-input" 
                                                       min="0" 
                                                       value="0" 
                                                       data-produit-id="{{ $produit->id }}"
                                                       style="width: 80px;">
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control prix-input" 
                                                       min="0" 
                                                       step="0.01"
                                                       value="{{ $produit->prix_unitaire }}" 
                                                       data-produit-id="{{ $produit->id }}"
                                                       style="width: 100px;">
                                            </td>
                                            <td>
                                                <button type="button" 
                                                        class="btn btn-sm btn-primary add-to-cart" 
                                                        data-produit-id="{{ $produit->id }}"
                                                        data-nom="{{ $produit->nom }}"
                                                        data-prix-suggere="{{ $produit->prix_unitaire }}">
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
                <!-- Panier de vente -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Panier de vente</h6>
                    </div>
                    <div class="card-body">
                        <div id="panier-items">
                            <div class="text-center text-muted py-4" id="panier-vide">
                                <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                <p>Votre panier est vide</p>
                            </div>
                        </div>
                        
                        <div class="border-top pt-3 mt-3" id="panier-resume" style="display: none;">
                            <div class="d-flex justify-content-between border-top pt-2">
                                <strong>Total:</strong>
                                <strong id="total-vente">0.00€</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card shadow">
                    <div class="card-body">
                        <button type="submit" class="btn btn-success btn-block" id="btn-enregistrer" disabled>
                            <i class="fas fa-save me-2"></i>Enregistrer la vente
                        </button>
                        <a href="{{ route('franchise.ventes.index') }}" class="btn btn-outline-secondary btn-block mt-2">
                            Annuler
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Template pour le panier -->
    <template id="panier-item-template">
        <div class="panier-item mb-2 p-2 border rounded" data-produit-id="">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <div class="font-weight-bold produit-nom"></div>
                    <small class="text-muted">
                        <span class="produit-quantite"></span> × <span class="produit-prix"></span>€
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
            <input type="hidden" name="produits[][prix_vente]" class="input-prix">
        </div>
    </template>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    let panier = [];
    
    // Recherche de produits
    $('#searchProduit').on('input', function() {
        const search = $(this).val().toLowerCase();
        
        $('#produitsTable tbody tr').each(function() {
            const nom = $(this).data('nom');
            const match = nom.includes(search);
            $(this).toggle(match);
        });
    });
    
    // Ajouter au panier
    $('.add-to-cart').on('click', function() {
        const produitId = $(this).data('produit-id');
        const nom = $(this).data('nom');
        const quantiteInput = $(`input[data-produit-id="${produitId}"].quantite-input`);
        const prixInput = $(`input[data-produit-id="${produitId}"].prix-input`);
        const quantite = parseInt(quantiteInput.val());
        const prixVente = parseFloat(prixInput.val());
        
        if (quantite <= 0) {
            alert('Veuillez saisir une quantité valide');
            return;
        }
        
        if (prixVente <= 0) {
            alert('Veuillez saisir un prix de vente valide');
            return;
        }
        
        const total = quantite * prixVente;
        
        // Vérifier si le produit existe déjà dans le panier
        const existingIndex = panier.findIndex(item => item.id === produitId);
        
        if (existingIndex >= 0) {
            panier[existingIndex].quantite += quantite;
            panier[existingIndex].total = panier[existingIndex].quantite * panier[existingIndex].prix_vente;
        } else {
            panier.push({
                id: produitId,
                nom: nom,
                quantite: quantite,
                prix_vente: prixVente,
                total: total
            });
        }
        
        // Remettre à zéro les inputs
        quantiteInput.val(0);
        
        updatePanier();
    });
    
    // Supprimer du panier
    $(document).on('click', '.remove-item', function() {
        const produitId = $(this).closest('.panier-item').data('produit-id');
        panier = panier.filter(item => item.id != produitId);
        updatePanier();
    });
    
    function updatePanier() {
        const panierContainer = $('#panier-items');
        const panierVide = $('#panier-vide');
        const panierResume = $('#panier-resume');
        const btnEnregistrer = $('#btn-enregistrer');
        
        // Vider le panier visuel
        panierContainer.find('.panier-item').remove();
        
        if (panier.length === 0) {
            panierVide.show();
            panierResume.hide();
            btnEnregistrer.prop('disabled', true);
            return;
        }
        
        panierVide.hide();
        panierResume.show();
        btnEnregistrer.prop('disabled', false);
        
        let totalVente = 0;
        
        // Ajouter chaque item du panier
        panier.forEach((item, index) => {
            const template = document.getElementById('panier-item-template');
            const clone = template.content.cloneNode(true);
            
            $(clone).find('.panier-item').attr('data-produit-id', item.id);
            $(clone).find('.produit-nom').text(item.nom);
            $(clone).find('.produit-quantite').text(item.quantite);
            $(clone).find('.produit-prix').text(item.prix_vente.toFixed(2));
            $(clone).find('.produit-total').text(item.total.toFixed(2) + '€');
            
            // Utiliser un index pour créer un format correct
            $(clone).find('.input-id').attr('name', `produits[${index}][id]`).val(item.id);
            $(clone).find('.input-quantite').attr('name', `produits[${index}][quantite]`).val(item.quantite);
            $(clone).find('.input-prix').attr('name', `produits[${index}][prix_vente]`).val(item.prix_vente);
            
            panierContainer.append(clone);
            
            totalVente += item.total;
        });
        
        $('#total-vente').text(totalVente.toFixed(2) + '€');
    }
    
    // Validation du formulaire
    $('#venteForm').on('submit', function(e) {
        if (panier.length === 0) {
            e.preventDefault();
            alert('Veuillez ajouter au moins un produit à votre vente');
            return false;
        }
    });
});
</script>
@endsection
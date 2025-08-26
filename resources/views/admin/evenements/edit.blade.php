@extends('layouts.admin')

@section('title', 'Modifier l\'événement')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-edit text-warning me-2"></i>Modifier l'événement</h1>
            <p class="text-muted mb-0">{{ $evenement->titre }} • {{ $evenement->type_evenement_libelle }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.evenements.show', $evenement) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour aux détails
            </a>
            <a href="{{ route('admin.evenements.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list me-2"></i>Liste des événements
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.evenements.update', $evenement) }}">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Informations principales -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations principales</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="titre" class="form-label">Titre de l'événement *</label>
                                <input type="text" class="form-control @error('titre') is-invalid @enderror" 
                                       id="titre" name="titre" value="{{ old('titre', $evenement->titre) }}" required>
                                @error('titre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="type_evenement" class="form-label">Type d'événement *</label>
                                <select class="form-select @error('type_evenement') is-invalid @enderror" 
                                        id="type_evenement" name="type_evenement" required>
                                    <option value="">Choisir un type</option>
                                    <option value="degustation" {{ old('type_evenement', $evenement->type_evenement) == 'degustation' ? 'selected' : '' }}>
                                        Dégustation
                                    </option>
                                    <option value="achat_avantageux" {{ old('type_evenement', $evenement->type_evenement) == 'achat_avantageux' ? 'selected' : '' }}>
                                        Achat avantageux
                                    </option>
                                    <option value="animation" {{ old('type_evenement', $evenement->type_evenement) == 'animation' ? 'selected' : '' }}>
                                        Animation
                                    </option>
                                </select>
                                @error('type_evenement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description', $evenement->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date_debut" class="form-label">Date et heure de début *</label>
                                <input type="datetime-local" class="form-control @error('date_debut') is-invalid @enderror" 
                                       id="date_debut" name="date_debut" 
                                       value="{{ old('date_debut', $evenement->date_debut ? $evenement->date_debut->format('Y-m-d\TH:i') : '') }}" required>
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date_fin" class="form-label">Date et heure de fin</label>
                                <input type="datetime-local" class="form-control @error('date_fin') is-invalid @enderror" 
                                       id="date_fin" name="date_fin" 
                                       value="{{ old('date_fin', $evenement->date_fin ? $evenement->date_fin->format('Y-m-d\TH:i') : '') }}">
                                @error('date_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Localisation -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Localisation</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="camion_id" class="form-label">Camion</label>
                                <select class="form-select @error('camion_id') is-invalid @enderror" 
                                        id="camion_id" name="camion_id">
                                    <option value="">Aucun camion spécifique</option>
                                    @foreach($camions as $camion)
                                        <option value="{{ $camion->id }}" {{ old('camion_id', $evenement->camion_id) == $camion->id ? 'selected' : '' }}>
                                            {{ $camion->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('camion_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="entrepot_id" class="form-label">Entrepôt</label>
                                <select class="form-select @error('entrepot_id') is-invalid @enderror" 
                                        id="entrepot_id" name="entrepot_id">
                                    <option value="">Aucun entrepôt</option>
                                    @foreach($entrepots as $entrepot)
                                        <option value="{{ $entrepot->id }}" {{ old('entrepot_id', $evenement->entrepot_id) == $entrepot->id ? 'selected' : '' }}>
                                            {{ $entrepot->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('entrepot_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="lieu" class="form-label">Lieu personnalisé</label>
                                <input type="text" class="form-control @error('lieu') is-invalid @enderror" 
                                       id="lieu" name="lieu" value="{{ old('lieu', $evenement->lieu) }}" 
                                       placeholder="Ex: Place du marché">
                                @error('lieu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="adresse_complete" class="form-label">Adresse complète</label>
                            <textarea class="form-control @error('adresse_complete') is-invalid @enderror" 
                                      id="adresse_complete" name="adresse_complete" rows="2">{{ old('adresse_complete', $evenement->adresse_complete) }}</textarea>
                            @error('adresse_complete')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Informations complémentaires -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info me-2"></i>Informations complémentaires</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="conditions" class="form-label">Conditions particulières</label>
                            <textarea class="form-control @error('conditions') is-invalid @enderror" 
                                      id="conditions" name="conditions" rows="3" 
                                      placeholder="Ex: Réservé aux membres fidèles, Sur présentation de la carte...">{{ old('conditions', $evenement->conditions) }}</textarea>
                            @error('conditions')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="informations_pratiques" class="form-label">Informations pratiques</label>
                            <textarea class="form-control @error('informations_pratiques') is-invalid @enderror" 
                                      id="informations_pratiques" name="informations_pratiques" rows="3"
                                      placeholder="Ex: Apporter votre carte de fidélité, Parking gratuit...">{{ old('informations_pratiques', $evenement->informations_pratiques) }}</textarea>
                            @error('informations_pratiques')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Configuration -->
            <div class="col-lg-4">
                <!-- Informations sur les inscriptions existantes -->
                @if($evenement->inscriptions->count() > 0)
                    <div class="alert alert-info mb-4">
                        <h6><i class="fas fa-users me-2"></i>Inscriptions existantes</h6>
                        <p class="mb-2">Cet événement a déjà <strong>{{ $evenement->inscriptions->count() }} inscription(s)</strong>.</p>
                        <small>Modifiez prudemment les paramètres d'inscription pour ne pas impacter les participants déjà inscrits.</small>
                    </div>
                @endif

                <!-- Inscriptions -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Gestion des inscriptions</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="inscription_requise" 
                                   name="inscription_requise" value="1" {{ old('inscription_requise', $evenement->inscription_requise) ? 'checked' : '' }}>
                            <label class="form-check-label" for="inscription_requise">
                                Inscription requise
                            </label>
                        </div>

                        <div id="inscription-details" style="display: {{ old('inscription_requise', $evenement->inscription_requise) ? 'block' : 'none' }}">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="inscription_ouverte" 
                                       name="inscription_ouverte" value="1" {{ old('inscription_ouverte', $evenement->inscription_ouverte) ? 'checked' : '' }}>
                                <label class="form-check-label" for="inscription_ouverte">
                                    Inscriptions ouvertes
                                </label>
                            </div>

                            <div class="mb-3">
                                <label for="places_disponibles" class="form-label">Nombre de places</label>
                                <input type="number" class="form-control @error('places_disponibles') is-invalid @enderror" 
                                       id="places_disponibles" name="places_disponibles" 
                                       value="{{ old('places_disponibles', $evenement->places_disponibles) }}" 
                                       min="1" placeholder="Laissez vide pour illimité">
                                @error('places_disponibles')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="limite_inscription" class="form-label">Limite d'inscription</label>
                                <input type="datetime-local" class="form-control @error('limite_inscription') is-invalid @enderror" 
                                       id="limite_inscription" name="limite_inscription" 
                                       value="{{ old('limite_inscription', $evenement->limite_inscription ? $evenement->limite_inscription->format('Y-m-d\TH:i') : '') }}">
                                <small class="form-text text-muted">Laissez vide pour aucune limite</small>
                                @error('limite_inscription')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tarification -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-euro-sign me-2"></i>Tarification</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="prix" class="form-label">Prix de participation</label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('prix') is-invalid @enderror" 
                                       id="prix" name="prix" value="{{ old('prix', $evenement->prix) }}" 
                                       step="0.01" min="0" placeholder="0.00">
                                <span class="input-group-text">€</span>
                            </div>
                            <small class="form-text text-muted">Laissez vide ou 0 pour gratuit</small>
                            @error('prix')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Promotions (pour achats avantageux) -->
                <div class="card mb-4" id="promo-card" style="display: {{ old('type_evenement', $evenement->type_evenement) === 'achat_avantageux' ? 'block' : 'none' }}">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-percent me-2"></i>Configuration promotion</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="reduction_pourcentage" class="form-label">Réduction (%)</label>
                                <input type="number" class="form-control @error('reduction_pourcentage') is-invalid @enderror" 
                                       id="reduction_pourcentage" name="reduction_pourcentage" 
                                       value="{{ old('reduction_pourcentage', $evenement->reduction_pourcentage) }}" 
                                       min="0" max="100" step="0.01">
                                @error('reduction_pourcentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6 mb-3">
                                <label for="reduction_montant" class="form-label">Montant fixe (€)</label>
                                <input type="number" class="form-control @error('reduction_montant') is-invalid @enderror" 
                                       id="reduction_montant" name="reduction_montant" 
                                       value="{{ old('reduction_montant', $evenement->reduction_montant) }}" 
                                       min="0" step="0.01">
                                @error('reduction_montant')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-warning w-100 mb-2">
                            <i class="fas fa-save me-2"></i>Mettre à jour l'événement
                        </button>
                        <a href="{{ route('admin.evenements.show', $evenement) }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-2"></i>Annuler les modifications
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de l'affichage conditionnel des inscriptions
    const inscriptionRequise = document.getElementById('inscription_requise');
    const inscriptionDetails = document.getElementById('inscription-details');

    inscriptionRequise.addEventListener('change', function() {
        inscriptionDetails.style.display = this.checked ? 'block' : 'none';
    });

    // Gestion de l'affichage conditionnel des promotions
    const typeEvenement = document.getElementById('type_evenement');
    const promoCard = document.getElementById('promo-card');

    function togglePromoCard() {
        if (typeEvenement.value === 'achat_avantageux') {
            promoCard.style.display = 'block';
        } else {
            promoCard.style.display = 'none';
        }
    }

    typeEvenement.addEventListener('change', togglePromoCard);

    // Validation des réductions (soit pourcentage soit montant fixe)
    const reductionPourcentage = document.getElementById('reduction_pourcentage');
    const reductionMontant = document.getElementById('reduction_montant');

    reductionPourcentage.addEventListener('input', function() {
        if (this.value) {
            reductionMontant.value = '';
        }
    });

    reductionMontant.addEventListener('input', function() {
        if (this.value) {
            reductionPourcentage.value = '';
        }
    });
});
</script>
@endsection
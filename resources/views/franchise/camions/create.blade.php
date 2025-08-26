@extends('layouts.franchise')

@section('title', 'Ajouter un nouveau camion')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Ajouter un nouveau camion</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('franchise.camions.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du camion</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('franchise.camions.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="nom" class="form-label">Nom du camion <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                           id="nom" name="nom" value="{{ old('nom') }}" required>
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="numero_immatriculation" class="form-label">Numéro d'immatriculation <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('numero_immatriculation') is-invalid @enderror" 
                                           id="numero_immatriculation" name="numero_immatriculation" 
                                           value="{{ old('numero_immatriculation') }}" required>
                                    @error('numero_immatriculation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="marque" class="form-label">Marque <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('marque') is-invalid @enderror" 
                                           id="marque" name="marque" value="{{ old('marque') }}" required>
                                    @error('marque')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="modele" class="form-label">Modèle <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('modele') is-invalid @enderror" 
                                           id="modele" name="modele" value="{{ old('modele') }}" required>
                                    @error('modele')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="annee" class="form-label">Année <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('annee') is-invalid @enderror" 
                                           id="annee" name="annee" value="{{ old('annee', date('Y')) }}" 
                                           min="1990" max="{{ date('Y') + 1 }}" required>
                                    @error('annee')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="capacite_volume" class="form-label">Capacité volume (m³) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.1" class="form-control @error('capacite_volume') is-invalid @enderror" 
                                           id="capacite_volume" name="capacite_volume" 
                                           value="{{ old('capacite_volume') }}" required>
                                    @error('capacite_volume')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="capacite_poids" class="form-label">Capacité poids (kg) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('capacite_poids') is-invalid @enderror" 
                                           id="capacite_poids" name="capacite_poids" 
                                           value="{{ old('capacite_poids') }}" required>
                                    @error('capacite_poids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                                    <select class="form-control @error('statut') is-invalid @enderror" id="statut" name="statut" required>
                                        <option value="">Sélectionner un statut</option>
                                        <option value="disponible" {{ old('statut') === 'disponible' ? 'selected' : '' }}>Disponible</option>
                                        <option value="en_mission" {{ old('statut') === 'en_mission' ? 'selected' : '' }}>En mission</option>
                                        <option value="maintenance" {{ old('statut') === 'maintenance' ? 'selected' : '' }}>En maintenance</option>
                                        <option value="hors_service" {{ old('statut') === 'hors_service' ? 'selected' : '' }}>Hors service</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="couleur" class="form-label">Couleur</label>
                                    <input type="text" class="form-control @error('couleur') is-invalid @enderror" 
                                           id="couleur" name="couleur" value="{{ old('couleur') }}">
                                    @error('couleur')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="numero_chassis" class="form-label">Numéro de chassis</label>
                                    <input type="text" class="form-control @error('numero_chassis') is-invalid @enderror" 
                                           id="numero_chassis" name="numero_chassis" value="{{ old('numero_chassis') }}">
                                    @error('numero_chassis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="adresse" class="form-label">Adresse de stationnement</label>
                            <textarea class="form-control @error('adresse') is-invalid @enderror" 
                                      id="adresse" name="adresse" rows="2">{{ old('adresse') }}</textarea>
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="equipements" class="form-label">Équipements</label>
                            <textarea class="form-control @error('equipements') is-invalid @enderror" 
                                      id="equipements" name="equipements" rows="3" 
                                      placeholder="Frigo, Plancha, Four, Évier, etc.">{{ old('equipements') }}</textarea>
                            @error('equipements')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="date_derniere_revision" class="form-label">Date dernière révision</label>
                                    <input type="date" class="form-control @error('date_derniere_revision') is-invalid @enderror" 
                                           id="date_derniere_revision" name="date_derniere_revision" 
                                           value="{{ old('date_derniere_revision') }}">
                                    @error('date_derniere_revision')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="date_prochaine_revision" class="form-label">Date prochaine révision</label>
                                    <input type="date" class="form-control @error('date_prochaine_revision') is-invalid @enderror" 
                                           id="date_prochaine_revision" name="date_prochaine_revision" 
                                           value="{{ old('date_prochaine_revision') }}">
                                    @error('date_prochaine_revision')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('franchise.camions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-plus"></i> Ajouter le camion
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Informations</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small">
                        <i class="fas fa-info-circle"></i> 
                        Remplissez les informations de votre nouveau camion. Les champs marqués d'un astérisque (<span class="text-danger">*</span>) sont obligatoires.
                    </p>
                    <hr>
                    <h6 class="font-weight-bold">Conseils :</h6>
                    <ul class="text-muted small">
                        <li>Utilisez un nom facilement reconnaissable</li>
                        <li>Vérifiez bien le numéro d'immatriculation</li>
                        <li>Les capacités doivent être en m³ et kg</li>
                        <li>Listez tous les équipements importants</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Statuts disponibles</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge" style="background-color: #28a745 !important; color: white !important; font-size: 0.8rem; padding: 4px 8px;">
                            <i class="fas fa-check"></i> Disponible
                        </span>
                        <small class="text-muted d-block">Prêt à partir en mission</small>
                    </div>
                    <div class="mb-2">
                        <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-size: 0.8rem; padding: 4px 8px;">
                            <i class="fas fa-truck"></i> En mission
                        </span>
                        <small class="text-muted d-block">Actuellement en service</small>
                    </div>
                    <div class="mb-2">
                        <span class="badge" style="background-color: #ffc107 !important; color: #000000 !important; font-size: 0.8rem; padding: 4px 8px;">
                            <i class="fas fa-tools"></i> Maintenance
                        </span>
                        <small class="text-muted d-block">En réparation ou révision</small>
                    </div>
                    <div class="mb-2">
                        <span class="badge" style="background-color: #dc3545 !important; color: white !important; font-size: 0.8rem; padding: 4px 8px;">
                            <i class="fas fa-times"></i> Hors service
                        </span>
                        <small class="text-muted d-block">Indisponible temporairement</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
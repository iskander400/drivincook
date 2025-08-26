@extends('layouts.franchise')

@section('title', 'Modifier le Camion - ' . $camion->nom)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Modifier {{ $camion->nom }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('franchise.camions.show', $camion) }}" class="btn btn-sm btn-outline-secondary">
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
                    <form action="{{ route('franchise.camions.update', $camion) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="nom" class="form-label">Nom du camion <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                           id="nom" name="nom" value="{{ old('nom', $camion->nom) }}" required>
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
                                           value="{{ old('numero_immatriculation', $camion->numero_immatriculation) }}" required>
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
                                           id="marque" name="marque" value="{{ old('marque', $camion->marque) }}" required>
                                    @error('marque')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="modele" class="form-label">Modèle <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('modele') is-invalid @enderror" 
                                           id="modele" name="modele" value="{{ old('modele', $camion->modele) }}" required>
                                    @error('modele')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="annee" class="form-label">Année <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('annee') is-invalid @enderror" 
                                           id="annee" name="annee" value="{{ old('annee', $camion->annee) }}" 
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
                                           value="{{ old('capacite_volume', $camion->capacite_volume) }}" required>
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
                                           value="{{ old('capacite_poids', $camion->capacite_poids) }}" required>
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
                                        <option value="disponible" {{ old('statut', $camion->statut) === 'disponible' ? 'selected' : '' }}>Disponible</option>
                                        <option value="en_mission" {{ old('statut', $camion->statut) === 'en_mission' ? 'selected' : '' }}>En mission</option>
                                        <option value="maintenance" {{ old('statut', $camion->statut) === 'maintenance' ? 'selected' : '' }}>En maintenance</option>
                                        <option value="hors_service" {{ old('statut', $camion->statut) === 'hors_service' ? 'selected' : '' }}>Hors service</option>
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
                                           id="couleur" name="couleur" value="{{ old('couleur', $camion->couleur) }}">
                                    @error('couleur')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="numero_chassis" class="form-label">Numéro de chassis</label>
                                    <input type="text" class="form-control @error('numero_chassis') is-invalid @enderror" 
                                           id="numero_chassis" name="numero_chassis" value="{{ old('numero_chassis', $camion->numero_chassis) }}">
                                    @error('numero_chassis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="adresse" class="form-label">Adresse de stationnement</label>
                            <textarea class="form-control @error('adresse') is-invalid @enderror" 
                                      id="adresse" name="adresse" rows="2">{{ old('adresse', $camion->adresse) }}</textarea>
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="equipements" class="form-label">Équipements</label>
                            <textarea class="form-control @error('equipements') is-invalid @enderror" 
                                      id="equipements" name="equipements" rows="3" 
                                      placeholder="Frigo, Plancha, Four, Évier, etc.">{{ old('equipements', $camion->equipements) }}</textarea>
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
                                           value="{{ old('date_derniere_revision', $camion->date_derniere_revision?->format('Y-m-d')) }}">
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
                                           value="{{ old('date_prochaine_revision', $camion->date_prochaine_revision?->format('Y-m-d')) }}">
                                    @error('date_prochaine_revision')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3">{{ old('notes', $camion->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('franchise.camions.show', $camion) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer les modifications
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
                        Modifiez les informations de votre camion. Les champs marqués d'un astérisque (<span class="text-danger">*</span>) sont obligatoires.
                    </p>
                    <hr>
                    <p class="text-muted small">
                        <strong>Dernière modification:</strong><br>
                        {{ $camion->updated_at->format('d/m/Y à H:i') }}
                    </p>
                    <p class="text-muted small">
                        <strong>Créé le:</strong><br>
                        {{ $camion->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Zone dangereuse</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small">
                        Supprimer ce camion supprimera définitivement toutes les données associées.
                    </p>
                    <form action="{{ route('franchise.camions.destroy', $camion) }}" method="POST" 
                          onsubmit="return confirm('Êtes-vous absolument sûr de vouloir supprimer ce camion ? Cette action est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Supprimer le camion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
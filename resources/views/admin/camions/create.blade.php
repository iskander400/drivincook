@extends('layouts.admin')

@section('title', 'Ajouter un camion')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Ajouter un camion</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.camions.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du camion</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.camions.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="immatriculation" class="form-label">Immatriculation *</label>
                                <input type="text" class="form-control @error('immatriculation') is-invalid @enderror" 
                                       id="immatriculation" name="immatriculation" value="{{ old('immatriculation') }}" 
                                       placeholder="AB-123-CD" required>
                                @error('immatriculation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="numero_chassis" class="form-label">Numéro de châssis</label>
                                <input type="text" class="form-control @error('numero_chassis') is-invalid @enderror" 
                                       id="numero_chassis" name="numero_chassis" value="{{ old('numero_chassis') }}" 
                                       placeholder="VF1MA000052123456">
                                @error('numero_chassis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="marque" class="form-label">Marque *</label>
                                <select class="form-control @error('marque') is-invalid @enderror" id="marque" name="marque" required>
                                    <option value="">Sélectionner une marque</option>
                                    <option value="Renault" {{ old('marque') == 'Renault' ? 'selected' : '' }}>Renault</option>
                                    <option value="Iveco" {{ old('marque') == 'Iveco' ? 'selected' : '' }}>Iveco</option>
                                    <option value="Mercedes" {{ old('marque') == 'Mercedes' ? 'selected' : '' }}>Mercedes</option>
                                    <option value="Ford" {{ old('marque') == 'Ford' ? 'selected' : '' }}>Ford</option>
                                    <option value="Volkswagen" {{ old('marque') == 'Volkswagen' ? 'selected' : '' }}>Volkswagen</option>
                                    <option value="Fiat" {{ old('marque') == 'Fiat' ? 'selected' : '' }}>Fiat</option>
                                </select>
                                @error('marque')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="modele" class="form-label">Modèle *</label>
                                <input type="text" class="form-control @error('modele') is-invalid @enderror" 
                                       id="modele" name="modele" value="{{ old('modele') }}" 
                                       placeholder="Master Food Truck" required>
                                @error('modele')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="annee" class="form-label">Année *</label>
                                <input type="number" class="form-control @error('annee') is-invalid @enderror" 
                                       id="annee" name="annee" value="{{ old('annee') }}" 
                                       min="2000" max="{{ date('Y') + 1 }}" required>
                                @error('annee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="couleur" class="form-label">Couleur</label>
                                <select class="form-control @error('couleur') is-invalid @enderror" id="couleur" name="couleur">
                                    <option value="">Sélectionner une couleur</option>
                                    <option value="Blanc" {{ old('couleur') == 'Blanc' ? 'selected' : '' }}>Blanc</option>
                                    <option value="Rouge" {{ old('couleur') == 'Rouge' ? 'selected' : '' }}>Rouge</option>
                                    <option value="Bleu" {{ old('couleur') == 'Bleu' ? 'selected' : '' }}>Bleu</option>
                                    <option value="Vert" {{ old('couleur') == 'Vert' ? 'selected' : '' }}>Vert</option>
                                    <option value="Noir" {{ old('couleur') == 'Noir' ? 'selected' : '' }}>Noir</option>
                                    <option value="Gris" {{ old('couleur') == 'Gris' ? 'selected' : '' }}>Gris</option>
                                    <option value="Jaune" {{ old('couleur') == 'Jaune' ? 'selected' : '' }}>Jaune</option>
                                </select>
                                @error('couleur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="kilometrage" class="form-label">Kilométrage</label>
                                <input type="number" class="form-control @error('kilometrage') is-invalid @enderror" 
                                       id="kilometrage" name="kilometrage" value="{{ old('kilometrage', 0) }}" min="0">
                                @error('kilometrage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="statut" class="form-label">Statut *</label>
                                <select class="form-control @error('statut') is-invalid @enderror" id="statut" name="statut" required>
                                    <option value="disponible" {{ old('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                    <option value="en_mission" {{ old('statut') == 'en_mission' ? 'selected' : '' }}>En mission</option>
                                    <option value="maintenance" {{ old('statut') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="hors_service" {{ old('statut') == 'hors_service' ? 'selected' : '' }}>Hors service</option>
                                </select>
                                @error('statut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="capacite_volume" class="form-label">Capacité volume (m³) *</label>
                                <input type="number" step="0.1" class="form-control @error('capacite_volume') is-invalid @enderror" 
                                       id="capacite_volume" name="capacite_volume" value="{{ old('capacite_volume') }}" 
                                       placeholder="ex: 12.5" required>
                                @error('capacite_volume')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="capacite_poids" class="form-label">Capacité poids (kg) *</label>
                                <input type="number" class="form-control @error('capacite_poids') is-invalid @enderror" 
                                       id="capacite_poids" name="capacite_poids" value="{{ old('capacite_poids') }}" 
                                       placeholder="ex: 3 500" required>
                                @error('capacite_poids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="franchise_id" class="form-label">Franchise assignée</label>
                                <select class="form-control @error('franchise_id') is-invalid @enderror" id="franchise_id" name="franchise_id">
                                    <option value="">Aucune (pool général)</option>
                                    @foreach($franchises as $franchise)
                                        <option value="{{ $franchise->id }}" {{ old('franchise_id') == $franchise->id ? 'selected' : '' }}>
                                            {{ $franchise->nom_entreprise }} ({{ $franchise->user->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('franchise_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="emplacement_actuel" class="form-label">Emplacement actuel</label>
                                <input type="text" class="form-control @error('emplacement_actuel') is-invalid @enderror" 
                                       id="emplacement_actuel" name="emplacement_actuel" value="{{ old('emplacement_actuel') }}" 
                                       placeholder="Entrepôt Central Paris">
                                @error('emplacement_actuel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="date_derniere_revision" class="form-label">Date dernière révision</label>
                                <input type="date" class="form-control @error('date_derniere_revision') is-invalid @enderror" 
                                       id="date_derniere_revision" name="date_derniere_revision" value="{{ old('date_derniere_revision') }}">
                                @error('date_derniere_revision')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="date_prochaine_revision" class="form-label">Date prochaine révision</label>
                                <input type="date" class="form-control @error('date_prochaine_revision') is-invalid @enderror" 
                                       id="date_prochaine_revision" name="date_prochaine_revision" value="{{ old('date_prochaine_revision') }}">
                                @error('date_prochaine_revision')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" placeholder="Informations complémentaires...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.camions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Ajouter le camion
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
                        <li>Immatriculation</li>
                        <li>Marque et modèle</li>
                        <li>Année</li>
                        <li>Statut</li>
                    </ul>
                    
                    <h6 class="mt-3">Statuts disponibles :</h6>
                    <ul class="small">
                        <li><span class="badge bg-success">Disponible</span> - Prêt à être assigné</li>
                        <li><span class="badge bg-primary">En mission</span> - Actuellement utilisé</li>
                        <li><span class="badge bg-warning">Maintenance</span> - En réparation</li>
                        <li><span class="badge bg-danger">Hors service</span> - Non utilisable</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calculate next revision date when last revision is entered
    const derniereRevision = document.getElementById('date_derniere_revision');
    const prochaineRevision = document.getElementById('date_prochaine_revision');
    
    derniereRevision.addEventListener('change', function() {
        if (this.value && !prochaineRevision.value) {
            const lastDate = new Date(this.value);
            lastDate.setMonth(lastDate.getMonth() + 6); // Add 6 months
            prochaineRevision.value = lastDate.toISOString().split('T')[0];
        }
    });
    
    // Update status-dependent fields
    const statutSelect = document.getElementById('statut');
    const franchiseSelect = document.getElementById('franchise_id');
    
    statutSelect.addEventListener('change', function() {
        if (this.value === 'disponible') {
            // Clear franchise when status is available
            franchiseSelect.value = '';
        }
    });
});
</script>
@endsection
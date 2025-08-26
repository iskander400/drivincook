@extends('layouts.admin')

@section('title', 'Créer un entrepôt')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Créer un entrepôt</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.entrepots.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de l'entrepôt</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.entrepots.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom de l'entrepôt *</label>
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                   id="nom" name="nom" value="{{ old('nom') }}" 
                                   placeholder="Entrepôt Central Paris" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse *</label>
                            <input type="text" class="form-control @error('adresse') is-invalid @enderror" 
                                   id="adresse" name="adresse" value="{{ old('adresse') }}" 
                                   placeholder="123 Avenue de la République" required>
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="ville" class="form-label">Ville *</label>
                                <input type="text" class="form-control @error('ville') is-invalid @enderror" 
                                       id="ville" name="ville" value="{{ old('ville') }}" 
                                       placeholder="Paris" required>
                                @error('ville')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="code_postal" class="form-label">Code postal *</label>
                                <input type="text" class="form-control @error('code_postal') is-invalid @enderror" 
                                       id="code_postal" name="code_postal" value="{{ old('code_postal') }}" 
                                       placeholder="75011" required>
                                @error('code_postal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control @error('telephone') is-invalid @enderror" 
                                   id="telephone" name="telephone" value="{{ old('telephone') }}" 
                                   placeholder="01 42 35 67 89">
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="actif" name="actif" value="1" {{ old('actif', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="actif">
                                    Entrepôt actif
                                </label>
                            </div>
                            <div class="form-text">Les entrepôts inactifs ne peuvent pas recevoir de nouveaux stocks</div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.entrepots.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Créer l'entrepôt
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aide</h6>
                </div>
                <div class="card-body">
                    <h6>Informations obligatoires :</h6>
                    <ul class="small">
                        <li>Nom de l'entrepôt</li>
                        <li>Adresse complète</li>
                        <li>Ville</li>
                        <li>Code postal</li>
                    </ul>
                    
                    <h6 class="mt-3">Après création :</h6>
                    <ul class="small">
                        <li>Vous pourrez configurer les stocks</li>
                        <li>Assigner des franchises à cet entrepôt</li>
                        <li>Gérer les approvisionnements</li>
                        <li>Suivre les alertes de stock</li>
                    </ul>

                    <h6 class="mt-3">Conseils :</h6>
                    <ul class="small">
                        <li>Choisissez un nom explicite</li>
                        <li>Vérifiez l'adresse complète</li>
                        <li>Le téléphone facilite la logistique</li>
                        <li>Un entrepôt inactif ne reçoit plus de stock</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection